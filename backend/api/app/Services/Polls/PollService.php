<?php

namespace App\Services\Polls;

use App\Enums\PollStatus;
use App\Models\Municipality;
use App\Models\Poll;
use App\Models\PollOption;
use App\Models\PollVote;
use App\Models\User;
use App\Services\Admin\AuditLogService;
use App\Services\Platform\FeatureFlagService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class PollService
{
    public function __construct(
        private readonly FeatureFlagService $flags,
        private readonly AuditLogService $audit,
    ) {}

    public function assertEnabled(): void
    {
        if (! $this->flags->isEnabled('polls')) {
            throw ValidationException::withMessages([
                'polls' => ['Civic polls are not enabled for this city.'],
            ]);
        }
    }

    /**
     * @return Collection<int, Poll>
     */
    public function listOpenForCitizen(?User $user = null): Collection
    {
        $this->assertEnabled();

        $polls = Poll::query()
            ->with(['options' => fn ($query) => $query->orderBy('sort_order')])
            ->where('status', PollStatus::Active)
            ->where(function ($query): void {
                $query->whereNull('opens_at')->orWhere('opens_at', '<=', now());
            })
            ->where(function ($query): void {
                $query->whereNull('closes_at')->orWhere('closes_at', '>=', now());
            })
            ->orderByDesc('opens_at')
            ->get();

        return $this->hydratePollsForUser($polls, $user);
    }

    public function showForCitizen(User $user, Poll $poll): Poll
    {
        $this->assertEnabled();

        $poll->load(['options' => fn ($query) => $query->orderBy('sort_order')]);

        return $this->hydratePollForUser($poll, $user);
    }

    public function castVote(User $user, Poll $poll, PollOption $option): PollVote
    {
        $this->assertEnabled();

        if (! $poll->isOpen()) {
            throw ValidationException::withMessages([
                'poll' => ['This poll is not open for voting.'],
            ]);
        }

        if ($option->poll_id !== $poll->id) {
            throw ValidationException::withMessages([
                'option' => ['The selected option does not belong to this poll.'],
            ]);
        }

        $existing = PollVote::query()
            ->where('poll_id', $poll->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($existing) {
            throw ValidationException::withMessages([
                'poll' => ['You have already voted in this poll.'],
            ]);
        }

        return DB::transaction(function () use ($user, $poll, $option): PollVote {
            $vote = PollVote::query()->create([
                'poll_id' => $poll->id,
                'poll_option_id' => $option->id,
                'user_id' => $user->id,
            ]);

            $this->audit->record(
                'poll.voted',
                PollVote::class,
                (string) $vote->id,
                after: [
                    'poll_id' => $poll->id,
                    'poll_option_id' => $option->id,
                    'user_id' => $user->id,
                ],
                actor: $user,
            );

            return $vote;
        });
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function createPoll(array $attributes): Poll
    {
        return Poll::query()->create([
            'title' => trim((string) $attributes['title']),
            'description' => isset($attributes['description'])
                ? trim((string) $attributes['description'])
                : null,
            'status' => isset($attributes['status'])
                ? PollStatus::from((string) $attributes['status'])
                : PollStatus::Draft,
            'municipality_id' => $attributes['municipality_id'] ?? null,
            'opens_at' => $attributes['opens_at'] ?? null,
            'closes_at' => $attributes['closes_at'] ?? null,
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function updatePoll(Poll $poll, array $attributes): Poll
    {
        $poll->update([
            'title' => isset($attributes['title']) ? trim((string) $attributes['title']) : $poll->title,
            'description' => array_key_exists('description', $attributes)
                ? ($attributes['description'] !== null ? trim((string) $attributes['description']) : null)
                : $poll->description,
            'status' => isset($attributes['status'])
                ? PollStatus::from((string) $attributes['status'])
                : $poll->status,
            'opens_at' => $attributes['opens_at'] ?? $poll->opens_at,
            'closes_at' => $attributes['closes_at'] ?? $poll->closes_at,
        ]);

        return $poll->fresh();
    }

    public function addOption(Poll $poll, string $label, int $sortOrder = 0): PollOption
    {
        return PollOption::query()->create([
            'poll_id' => $poll->id,
            'label' => trim($label),
            'sort_order' => $sortOrder,
        ]);
    }

    public function closePoll(Poll $poll): Poll
    {
        $poll->update([
            'status' => PollStatus::Closed,
            'closes_at' => $poll->closes_at ?? now(),
        ]);

        return $poll->fresh();
    }

    /**
     * @return Collection<int, Poll>
     */
    public function listAll(): Collection
    {
        return Poll::query()
            ->withCount('votes')
            ->with(['options' => fn ($query) => $query->orderBy('sort_order')])
            ->orderByDesc('created_at')
            ->get();
    }

    /**
     * @param  Collection<int, Poll>  $polls
     * @return Collection<int, Poll>
     */
    private function hydratePollsForUser(Collection $polls, ?User $user): Collection
    {
        if ($user === null) {
            return $polls;
        }

        return $polls->map(fn (Poll $poll) => $this->hydratePollForUser($poll, $user));
    }

    private function hydratePollForUser(Poll $poll, User $user): Poll
    {
        $userVote = PollVote::query()
            ->with('option')
            ->where('poll_id', $poll->id)
            ->where('user_id', $user->id)
            ->first();

        $poll->user_vote_option_uuid = $userVote?->option?->uuid;

        $showResults = $poll->status === PollStatus::Closed || $userVote !== null;

        if ($showResults) {
            $poll->load([
                'options' => fn ($query) => $query
                    ->orderBy('sort_order')
                    ->withCount('votes'),
            ]);
            $poll->total_votes = $poll->votes()->count();
        }

        return $poll;
    }

    public function resolveMunicipalityId(?string $uuid): ?int
    {
        if ($uuid === null) {
            return null;
        }

        return Municipality::query()->where('uuid', $uuid)->value('id');
    }
}
