import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/features/polls/application/polls_controller.dart';
import 'package:citygen_mobile/features/polls/domain/poll_models.dart';

class PollsScreen extends ConsumerStatefulWidget {
  const PollsScreen({super.key});

  @override
  ConsumerState<PollsScreen> createState() => _PollsScreenState();
}

class _PollsScreenState extends ConsumerState<PollsScreen> {
  String? _votingPollUuid;

  @override
  void initState() {
    super.initState();
    Future.microtask(() => ref.read(pollsControllerProvider.notifier).refresh());
  }

  @override
  Widget build(BuildContext context) {
    final snapshot = ref.watch(pollsControllerProvider);
    final colors = context.cgColors;

    return Scaffold(
      appBar: AppBar(title: const Text('Civic Polls')),
      body: snapshot.when(
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (error, _) => Center(child: Text(error.toString())),
        data: (data) {
          if (!data.enabled) {
            return const Center(
              child: Padding(
                padding: EdgeInsets.all(CgSpacing.lg),
                child: Text(
                  'Civic polls are not available in your city yet.',
                  textAlign: TextAlign.center,
                ),
              ),
            );
          }

          if (data.polls.isEmpty) {
            return const Center(
              child: Padding(
                padding: EdgeInsets.all(CgSpacing.lg),
                child: Text('No open polls right now. Check back soon.'),
              ),
            );
          }

          return RefreshIndicator(
            onRefresh: () => ref.read(pollsControllerProvider.notifier).refresh(),
            child: ListView(
              padding: const EdgeInsets.all(CgSpacing.lg),
              children: data.polls
                  .map(
                    (poll) => _PollCard(
                      poll: poll,
                      isVoting: _votingPollUuid == poll.uuid,
                      onVote: (optionUuid) => _vote(poll.uuid, optionUuid),
                      colors: colors,
                    ),
                  )
                  .toList(growable: false),
            ),
          );
        },
      ),
    );
  }

  Future<void> _vote(String pollUuid, String optionUuid) async {
    setState(() => _votingPollUuid = pollUuid);

    try {
      await ref.read(pollsControllerProvider.notifier).vote(
            pollUuid: pollUuid,
            optionUuid: optionUuid,
          );
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Thanks for voting!')),
        );
      }
    } catch (error) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(error.toString())),
        );
      }
    } finally {
      if (mounted) {
        setState(() => _votingPollUuid = null);
      }
    }
  }
}

class _PollCard extends StatelessWidget {
  const _PollCard({
    required this.poll,
    required this.isVoting,
    required this.onVote,
    required this.colors,
  });

  final CivicPoll poll;
  final bool isVoting;
  final ValueChanged<String> onVote;
  final CgColors colors;

  @override
  Widget build(BuildContext context) {
    final showResults = poll.hasVoted || poll.status == 'closed';

    return Card(
      margin: const EdgeInsets.only(bottom: CgSpacing.md),
      child: Padding(
        padding: const EdgeInsets.all(CgSpacing.md),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(poll.title, style: Theme.of(context).textTheme.titleMedium),
            if (poll.description != null) ...[
              const SizedBox(height: CgSpacing.xs),
              Text(poll.description!),
            ],
            const SizedBox(height: CgSpacing.sm),
            ...poll.options.map(
              (option) {
                final selected = poll.userVoteOptionUuid == option.uuid;
                final voteCount = option.voteCount;

                return Padding(
                  padding: const EdgeInsets.only(bottom: CgSpacing.xs),
                  child: InkWell(
                    onTap: poll.isOpen && !poll.hasVoted && !isVoting
                        ? () => onVote(option.uuid)
                        : null,
                    borderRadius: BorderRadius.circular(CgRadius.sm),
                    child: Container(
                      padding: const EdgeInsets.symmetric(
                        horizontal: CgSpacing.sm,
                        vertical: CgSpacing.sm,
                      ),
                      decoration: BoxDecoration(
                        borderRadius: BorderRadius.circular(CgRadius.sm),
                        border: Border.all(
                          color: selected ? colors.primary : colors.borderSubtle,
                        ),
                        color: selected
                            ? colors.primary.withValues(alpha: 0.08)
                            : null,
                      ),
                      child: Row(
                        children: [
                          Expanded(child: Text(option.label)),
                          if (showResults && voteCount != null)
                            Text('$voteCount'),
                          if (selected)
                            Padding(
                              padding: const EdgeInsets.only(left: CgSpacing.xs),
                              child: Icon(Icons.check_circle, color: colors.primary, size: 18),
                            ),
                        ],
                      ),
                    ),
                  ),
                );
              },
            ),
            if (showResults && poll.totalVotes != null) ...[
              const SizedBox(height: CgSpacing.xs),
              Text(
                '${poll.totalVotes} total votes',
                style: Theme.of(context).textTheme.bodySmall,
              ),
            ],
            if (poll.isOpen && !poll.hasVoted)
              Text(
                isVoting ? 'Submitting vote…' : 'Tap an option to vote',
                style: Theme.of(context).textTheme.bodySmall,
              ),
          ],
        ),
      ),
    );
  }
}
