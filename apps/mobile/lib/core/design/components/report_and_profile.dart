import 'package:flutter/material.dart';

import '../tokens/cg_colors.dart';
import '../tokens/cg_enums.dart';
import '../tokens/cg_spacing.dart';
import 'badges.dart';
import 'buttons.dart';

class ReportCard extends StatelessWidget {
  const ReportCard({
    super.key,
    required this.category,
    required this.severity,
    required this.timeAgo,
    required this.distanceLabel,
    required this.confirmations,
    this.onStillThere,
    this.onView,
  });

  final String category;
  final CgSeverity severity;
  final String timeAgo;
  final String distanceLabel;
  final int confirmations;
  final VoidCallback? onStillThere;
  final VoidCallback? onView;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    return Container(
      padding: const EdgeInsets.all(CgSpacing.md),
      decoration: BoxDecoration(
        color: colors.surfaceElevated,
        borderRadius: BorderRadius.circular(CgRadius.lg),
        border: Border.all(color: colors.borderSubtle),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              HazardBadge(label: category),
              const SizedBox(width: CgSpacing.xs),
              SeverityBadge(severity: severity),
            ],
          ),
          const SizedBox(height: CgSpacing.sm),
          Text(
            'Reported $timeAgo · $distanceLabel',
            style: Theme.of(
              context,
            ).textTheme.bodyMedium?.copyWith(color: colors.textSecondary),
          ),
          const SizedBox(height: CgSpacing.xs),
          VerificationBadge(
            state: confirmations > 0
                ? CgVerificationState.communityConfirmed
                : CgVerificationState.unverified,
            confirmations: confirmations > 0 ? confirmations : null,
          ),
          if (onStillThere != null || onView != null) ...[
            const SizedBox(height: CgSpacing.md),
            Row(
              children: [
                if (onStillThere != null)
                  Expanded(
                    child: SecondaryButton(
                      label: 'Still there',
                      onPressed: onStillThere,
                    ),
                  ),
                if (onStillThere != null && onView != null)
                  const SizedBox(width: CgSpacing.xs),
                if (onView != null)
                  Expanded(
                    child: PrimaryButton(label: 'View', onPressed: onView),
                  ),
              ],
            ),
          ],
        ],
      ),
    );
  }
}

class UserAvatar extends StatelessWidget {
  const UserAvatar({super.key, this.imageUrl, this.name = '?', this.size = 40});

  final String? imageUrl;
  final String name;
  final double size;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    final initial = name.trim().isEmpty ? '?' : name.trim()[0].toUpperCase();
    return Semantics(
      label: 'Avatar for $name',
      child: CircleAvatar(
        radius: size / 2,
        backgroundColor: colors.primaryMuted,
        backgroundImage: imageUrl != null ? NetworkImage(imageUrl!) : null,
        child: imageUrl == null
            ? Text(
                initial,
                style: Theme.of(
                  context,
                ).textTheme.titleMedium?.copyWith(color: colors.primary),
              )
            : null,
      ),
    );
  }
}

class XPProgress extends StatelessWidget {
  const XPProgress({
    super.key,
    required this.levelName,
    required this.levelNumber,
    required this.currentXp,
    required this.xpToNext,
    required this.progress,
  });

  final String levelName;
  final int levelNumber;
  final int currentXp;
  final int xpToNext;
  final double progress;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          '$levelName · Level $levelNumber',
          style: Theme.of(context).textTheme.titleMedium,
        ),
        const SizedBox(height: CgSpacing.xxs),
        Text('$currentXp XP', style: Theme.of(context).textTheme.bodySmall),
        const SizedBox(height: CgSpacing.xs),
        ClipRRect(
          borderRadius: BorderRadius.circular(CgRadius.xs),
          child: LinearProgressIndicator(
            value: progress.clamp(0.0, 1.0),
            minHeight: 8,
            backgroundColor: colors.primaryMuted,
            color: colors.primary,
          ),
        ),
        const SizedBox(height: CgSpacing.xxs),
        Text(
          '$xpToNext XP to next level',
          style: Theme.of(context).textTheme.bodySmall,
        ),
      ],
    );
  }
}
