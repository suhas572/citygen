import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/features/leaderboard/application/leaderboard_controller.dart';
import 'package:citygen_mobile/features/leaderboard/domain/leaderboard_snapshot.dart';

class LeaderboardScreen extends ConsumerWidget {
  const LeaderboardScreen({super.key});

  static const _periods = [
    LeaderboardPeriod.week,
    LeaderboardPeriod.month,
    LeaderboardPeriod.all,
  ];

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    return DefaultTabController(
      length: _periods.length,
      child: Scaffold(
        appBar: AppBar(
          title: const Text('Leaderboard'),
          bottom: const TabBar(
            tabs: [
              Tab(text: 'This week'),
              Tab(text: 'This month'),
              Tab(text: 'All time'),
            ],
          ),
        ),
        body: TabBarView(
          children: _periods
              .map((period) => _LeaderboardTab(period: period))
              .toList(growable: false),
        ),
      ),
    );
  }
}

class _LeaderboardTab extends ConsumerWidget {
  const _LeaderboardTab({required this.period});

  final LeaderboardPeriod period;

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final snapshot = ref.watch(leaderboardControllerProvider(period));
    final colors = context.cgColors;

    return snapshot.when(
      loading: () => const Center(child: CircularProgressIndicator()),
      error: (_, __) => const ErrorState(
        title: 'Could not load leaderboard',
        message: 'Pull to refresh and try again.',
      ),
      data: (board) {
        if (board.entries.isEmpty) {
          return const EmptyState(
            title: 'No rankings yet',
            message: 'Earn XP by reporting and verifying hazards.',
          );
        }

        return RefreshIndicator(
          onRefresh: () =>
              ref.read(leaderboardControllerProvider(period).notifier).refresh(),
          child: ListView.builder(
            padding: const EdgeInsets.all(CgSpacing.lg),
            itemCount: board.entries.length,
            itemBuilder: (context, index) {
              final entry = board.entries[index];
              return ListTile(
                shape: entry.isCurrentUser
                    ? RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(CgRadius.sm),
                        side: BorderSide(color: colors.primary),
                      )
                    : null,
                leading: Text(
                  '${entry.rank}',
                  style: Theme.of(context).textTheme.titleLarge,
                ),
                title: Text(
                  entry.isCurrentUser ? 'You · ${entry.name}' : entry.name,
                ),
                trailing: Text(
                  '${entry.xp} XP',
                  style: Theme.of(context).textTheme.titleMedium,
                ),
              );
            },
          ),
        );
      },
    );
  }
}
