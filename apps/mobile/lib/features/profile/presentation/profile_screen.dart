import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/features/auth/application/auth_controller.dart';
import 'package:citygen_mobile/features/badges/application/badges_controller.dart';
import 'package:citygen_mobile/features/profile/application/profile_controller.dart';
import 'package:citygen_mobile/features/polls/application/polls_controller.dart';
import 'package:citygen_mobile/features/adopt/application/adopt_controller.dart';
import 'package:citygen_mobile/features/rewards/application/rewards_controller.dart';
import 'package:citygen_mobile/features/sos/application/sos_controller.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

class ProfileScreen extends ConsumerStatefulWidget {
  const ProfileScreen({super.key});

  @override
  ConsumerState<ProfileScreen> createState() => _ProfileScreenState();
}

class _ProfileScreenState extends ConsumerState<ProfileScreen> {
  @override
  void initState() {
    super.initState();
    Future.microtask(() {
      ref.read(profileControllerProvider.notifier).refresh();
      ref.read(rewardsControllerProvider.notifier).refresh();
      ref.read(sosControllerProvider.notifier).refresh();
      ref.read(adoptControllerProvider.notifier).refresh();
      ref.read(pollsControllerProvider.notifier).refresh();
    });
  }

  @override
  Widget build(BuildContext context) {
    final profileState = ref.watch(profileControllerProvider);
    final badges = ref.watch(badgesControllerProvider).valueOrNull ??
        const <BadgeInfo>[];
    final rewards = ref.watch(rewardsControllerProvider).valueOrNull;
    final sos = ref.watch(sosControllerProvider).valueOrNull;
    final adopt = ref.watch(adoptControllerProvider).valueOrNull;
    final polls = ref.watch(pollsControllerProvider).valueOrNull;
    final colors = context.cgColors;

    return Scaffold(
      appBar: AppBar(
        title: const Text('Profile'),
        actions: [
          IconButton(
            tooltip: 'Edit profile',
            icon: const Icon(Icons.edit_outlined),
            onPressed: () => context.push('/profile/edit'),
          ),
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
      body: profileState.when(
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (error, _) => _ProfileError(
          message: error.toString(),
          onRetry: () => ref.read(profileControllerProvider.notifier).refresh(),
        ),
        data: (snapshot) {
          if (snapshot == null) {
            return const Center(child: Text('Profile unavailable.'));
          }

          final account = snapshot.account;
          final impact = snapshot.impact;
          final trust = _trustTierFromLabel(impact.trustLabel);

          return RefreshIndicator(
            onRefresh: () async {
              await ref.read(profileControllerProvider.notifier).refresh();
              await ref.read(rewardsControllerProvider.notifier).refresh();
            },
            child: ListView(
              padding: const EdgeInsets.all(CgSpacing.lg),
              children: [
                Row(
                  children: [
                    UserAvatar(name: account.displayLabel, size: 64),
                    const SizedBox(width: CgSpacing.md),
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            account.displayLabel,
                            style: Theme.of(context).textTheme.headlineMedium,
                          ),
                          if (account.profile.homeCity != null)
                            Text(
                              account.profile.homeCity!,
                              style: Theme.of(context)
                                  .textTheme
                                  .bodyMedium
                                  ?.copyWith(color: colors.textSecondary),
                            ),
                          TrustBadge(tier: trust),
                        ],
                      ),
                    ),
                  ],
                ),
                if (account.profile.bio != null &&
                    account.profile.bio!.isNotEmpty) ...[
                  const SizedBox(height: CgSpacing.md),
                  Text(account.profile.bio!),
                ],
                const SizedBox(height: CgSpacing.lg),
                if (sos?.config.enabled == true) ...[
                  Card(
                    color: colors.danger.withValues(alpha: 0.08),
                    child: ListTile(
                      leading: Icon(Icons.emergency_share, color: colors.danger),
                      title: const Text('Emergency SOS'),
                      subtitle: const Text(
                        'Share your location with city responders in an emergency.',
                      ),
                      trailing: Icon(Icons.chevron_right, color: colors.danger),
                      onTap: () => context.push('/sos'),
                    ),
                  ),
                  const SizedBox(height: CgSpacing.lg),
                ],
                if (adopt?.enabled == true) ...[
                  Card(
                    child: ListTile(
                      leading: Icon(Icons.cleaning_services_outlined, color: colors.primary),
                      title: const Text('Adopt-a-Street'),
                      subtitle: const Text(
                        'Steward a neighborhood block and check in when you visit.',
                      ),
                      trailing: const Icon(Icons.chevron_right),
                      onTap: () => context.push('/adopt-a-street'),
                    ),
                  ),
                  const SizedBox(height: CgSpacing.lg),
                ],
                if (polls?.enabled == true) ...[
                  Card(
                    child: ListTile(
                      leading: Icon(Icons.how_to_vote_outlined, color: colors.primary),
                      title: const Text('Civic Polls'),
                      subtitle: const Text(
                        'Vote on neighborhood questions from your city.',
                      ),
                      trailing: const Icon(Icons.chevron_right),
                      onTap: () => context.push('/polls'),
                    ),
                  ),
                  const SizedBox(height: CgSpacing.lg),
                ],
                XPProgress(
                  levelName: impact.levelName,
                  levelNumber: impact.levelNumber,
                  currentXp: impact.xp,
                  xpToNext: impact.xpToNext,
                  progress: impact.progress,
                ),
                const SizedBox(height: CgSpacing.lg),
                if (rewards != null) ...[
                  Row(
                    children: [
                      Text(
                        'Weekly challenges',
                        style: Theme.of(context).textTheme.titleLarge,
                      ),
                      const Spacer(),
                      Chip(
                        avatar: Icon(Icons.monetization_on_outlined, color: colors.primary),
                        label: Text('${rewards.coinBalance} coins'),
                      ),
                    ],
                  ),
                  const SizedBox(height: CgSpacing.sm),
                  ...rewards.challenges.map(
                    (challenge) => Card(
                      margin: const EdgeInsets.only(bottom: CgSpacing.sm),
                      child: ListTile(
                        title: Text(challenge.title),
                        subtitle: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            const SizedBox(height: CgSpacing.xxs),
                            Text(challenge.description),
                            const SizedBox(height: CgSpacing.xs),
                            LinearProgressIndicator(
                              value: challenge.completed ? 1 : challenge.progressRatio,
                            ),
                            const SizedBox(height: CgSpacing.xxs),
                            Text(
                              challenge.completed
                                  ? 'Completed · +${challenge.coinReward} coins'
                                  : '${challenge.progress}/${challenge.target} · +${challenge.coinReward} coins',
                            ),
                          ],
                        ),
                        trailing: challenge.completed
                            ? Icon(Icons.check_circle, color: colors.success)
                            : null,
                      ),
                    ),
                  ),
                  const SizedBox(height: CgSpacing.lg),
                ],
                Text('Your impact', style: Theme.of(context).textTheme.titleLarge),
                const SizedBox(height: CgSpacing.sm),
                Wrap(
                  spacing: CgSpacing.sm,
                  runSpacing: CgSpacing.sm,
                  children: [
                    _ImpactStat(
                      label: 'Reports',
                      value: '${impact.reportsCount}',
                    ),
                    _ImpactStat(
                      label: 'Verifications',
                      value: '${impact.verificationsCount}',
                    ),
                    _ImpactStat(
                      label: 'Resolved',
                      value: '${impact.resolvedCount}',
                    ),
                    _ImpactStat(
                      label: 'People helped',
                      value: '${impact.peopleHelped}',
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
                      child: Text(
                        impact.leaderboardRank == null
                            ? 'Leaderboard'
                            : '#${impact.leaderboardRank} this week',
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: CgSpacing.sm),
                ...badges.map(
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
        },
      ),
    );
  }

  CgTrustTier _trustTierFromLabel(String label) {
    final normalized = label.toLowerCase();
    if (normalized.contains('highly')) return CgTrustTier.highlyTrusted;
    if (normalized.contains('trusted')) return CgTrustTier.trusted;
    if (normalized.contains('reliable')) return CgTrustTier.reliable;
    return CgTrustTier.newbie;
  }
}

class _ProfileError extends StatelessWidget {
  const _ProfileError({required this.message, required this.onRetry});

  final String message;
  final VoidCallback onRetry;

  @override
  Widget build(BuildContext context) {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(CgSpacing.lg),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Text(message, textAlign: TextAlign.center),
            const SizedBox(height: CgSpacing.md),
            PrimaryButton(label: 'Retry', onPressed: onRetry),
          ],
        ),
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
