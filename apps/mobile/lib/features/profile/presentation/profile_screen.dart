import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/features/auth/application/auth_controller.dart';
import 'package:citygen_mobile/shared/mock/providers.dart';

class ProfileScreen extends ConsumerWidget {
  const ProfileScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final profile = ref.watch(profileProvider);
    final auth = ref.watch(authControllerProvider);
    final colors = context.cgColors;

    return Scaffold(
      appBar: AppBar(
        title: const Text('Profile'),
        actions: [
          IconButton(
            tooltip: 'Sign out',
            icon: const Icon(Icons.logout),
            onPressed: () async {
              await ref.read(authControllerProvider.notifier).logout();
              if (context.mounted) {
                context.go('/auth/welcome');
              }
            },
          ),
          IconButton(
            tooltip: 'Design gallery',
            icon: const Icon(Icons.palette_outlined),
            onPressed: () => context.push('/design-gallery'),
          ),
        ],
      ),
      body: ListView(
        padding: const EdgeInsets.all(CgSpacing.lg),
        children: [
          Row(
            children: [
              UserAvatar(name: profile.name, size: 64),
              const SizedBox(width: CgSpacing.md),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      auth.user?.name ?? profile.name,
                      style: Theme.of(context).textTheme.headlineMedium,
                    ),
                    TrustBadge(tier: profile.trust),
                  ],
                ),
              ),
            ],
          ),
          const SizedBox(height: CgSpacing.lg),
          XPProgress(
            levelName: profile.levelName,
            levelNumber: profile.levelNumber,
            currentXp: profile.xp,
            xpToNext: profile.xpToNext,
            progress: profile.progress,
          ),
          const SizedBox(height: CgSpacing.lg),
          Text('Your impact', style: Theme.of(context).textTheme.titleLarge),
          const SizedBox(height: CgSpacing.sm),
          Wrap(
            spacing: CgSpacing.sm,
            runSpacing: CgSpacing.sm,
            children: [
              _ImpactStat(label: 'Reports', value: '${profile.reportsCount}'),
              _ImpactStat(
                label: 'Verifications',
                value: '${profile.verificationsCount}',
              ),
              _ImpactStat(label: 'Resolved', value: '${profile.resolvedCount}'),
              _ImpactStat(
                label: 'People helped',
                value: '${profile.peopleHelped}',
              ),
            ],
          ),
          const SizedBox(height: CgSpacing.lg),
          Row(
            children: [
              Text('Badges', style: Theme.of(context).textTheme.titleLarge),
              const Spacer(),
              TextButton(
                onPressed: () => context.push('/leaderboard'),
                child: Text('#${profile.leaderboardRank} this week'),
              ),
            ],
          ),
          const SizedBox(height: CgSpacing.sm),
          ...profile.badges.map(
            (badge) => ListTile(
              contentPadding: EdgeInsets.zero,
              leading: Icon(
                badge.earned
                    ? Icons.military_tech
                    : Icons.military_tech_outlined,
                color: badge.earned ? colors.primary : colors.textSecondary,
              ),
              title: Text(badge.name),
              subtitle: Text(badge.description),
              trailing: badge.earned
                  ? Icon(Icons.check_circle, color: colors.success, size: 20)
                  : Text(
                      'Locked',
                      style: Theme.of(context).textTheme.bodySmall,
                    ),
            ),
          ),
        ],
      ),
    );
  }
}

class _ImpactStat extends StatelessWidget {
  const _ImpactStat({required this.label, required this.value});

  final String label;
  final String value;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    return Container(
      width: 150,
      padding: const EdgeInsets.all(CgSpacing.md),
      decoration: BoxDecoration(
        color: colors.surfaceOverlay,
        borderRadius: BorderRadius.circular(CgRadius.md),
        border: Border.all(color: colors.borderSubtle),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(value, style: Theme.of(context).textTheme.headlineMedium),
          Text(label, style: Theme.of(context).textTheme.bodySmall),
        ],
      ),
    );
  }
}

class LeaderboardScreen extends ConsumerWidget {
  const LeaderboardScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final entries = ref.watch(leaderboardProvider);
    final colors = context.cgColors;

    return DefaultTabController(
      length: 3,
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
          children: List.generate(3, (_) {
            return ListView.builder(
              padding: const EdgeInsets.all(CgSpacing.lg),
              itemCount: entries.length,
              itemBuilder: (context, index) {
                final entry = entries[index];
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
            );
          }),
        ),
      ),
    );
  }
}
