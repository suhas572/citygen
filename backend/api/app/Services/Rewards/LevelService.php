<?php

namespace App\Services\Rewards;

use App\Models\Level;
use Illuminate\Support\Collection;

final class LevelService
{
    /** @var Collection<int, Level>|null */
    private ?Collection $levels = null;

    /**
     * @return array{
     *     number: int,
     *     name: string,
     *     xp: int,
     *     xp_to_next: int,
     *     progress: float,
     *     total_xp: int
     * }
     */
    public function resolveForTotalXp(int $totalXp): array
    {
        $levels = $this->levels();
        $current = $levels->first() ?? $this->fallbackLevel();

        foreach ($levels as $level) {
            if ($totalXp >= $level->min_xp) {
                $current = $level;

                continue;
            }

            break;
        }

        $next = $levels->first(fn (Level $level) => $level->number === $current->number + 1);
        $xpIntoLevel = max(0, $totalXp - $current->min_xp);
        $xpSpan = $next ? max(1, $next->min_xp - $current->min_xp) : 1;
        $xpToNext = $next ? max(0, $next->min_xp - $totalXp) : 0;
        $progress = $next ? min(1.0, $xpIntoLevel / $xpSpan) : 1.0;

        return [
            'number' => $current->number,
            'name' => $current->name,
            'xp' => $xpIntoLevel,
            'xp_to_next' => $xpToNext,
            'progress' => round($progress, 2),
            'total_xp' => $totalXp,
        ];
    }

    /**
     * @return Collection<int, Level>
     */
    public function levels(): Collection
    {
        if ($this->levels === null) {
            $this->levels = Level::query()
                ->orderBy('min_xp')
                ->orderBy('number')
                ->get();
        }

        if ($this->levels->isEmpty()) {
            $this->levels = collect([$this->fallbackLevel()]);
        }

        return $this->levels;
    }

    private function fallbackLevel(): Level
    {
        return new Level([
            'number' => 1,
            'name' => 'Observer',
            'min_xp' => 0,
            'sort_order' => 1,
        ]);
    }
}
