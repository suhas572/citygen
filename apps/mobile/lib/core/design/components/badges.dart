import 'package:flutter/material.dart';

import '../tokens/cg_colors.dart';
import '../tokens/cg_enums.dart';
import '../tokens/cg_spacing.dart';

class SeverityBadge extends StatelessWidget {
  const SeverityBadge({super.key, required this.severity});

  final CgSeverity severity;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    final (label, color, icon) = switch (severity) {
      CgSeverity.critical => (
        'Critical',
        colors.criticalHazard,
        Icons.priority_high,
      ),
      CgSeverity.high => (
        'High',
        colors.highHazard,
        Icons.warning_amber_rounded,
      ),
      CgSeverity.medium => (
        'Medium',
        colors.mediumHazard,
        Icons.remove_circle_outline,
      ),
      CgSeverity.low => ('Low', colors.lowHazard, Icons.info_outline),
    };

    return Semantics(
      label: 'Severity $label',
      child: Container(
        padding: const EdgeInsets.symmetric(
          horizontal: CgSpacing.xs,
          vertical: CgSpacing.xxs,
        ),
        decoration: BoxDecoration(
          color: color.withValues(alpha: 0.14),
          borderRadius: BorderRadius.circular(CgRadius.xs),
          border: Border.all(color: color.withValues(alpha: 0.5)),
        ),
        child: Row(
          mainAxisSize: MainAxisSize.min,
          children: [
            Icon(icon, size: 14, color: color),
            const SizedBox(width: 4),
            Text(
              label,
              style: Theme.of(
                context,
              ).textTheme.labelMedium?.copyWith(color: color),
            ),
          ],
        ),
      ),
    );
  }
}

class HazardBadge extends StatelessWidget {
  const HazardBadge({
    super.key,
    required this.label,
    this.icon = Icons.report_problem_outlined,
  });

  final String label;
  final IconData icon;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    return Container(
      padding: const EdgeInsets.symmetric(
        horizontal: CgSpacing.xs,
        vertical: CgSpacing.xxs,
      ),
      decoration: BoxDecoration(
        color: colors.surfaceOverlay,
        borderRadius: BorderRadius.circular(CgRadius.xs),
        border: Border.all(color: colors.borderSubtle),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(icon, size: 14, color: colors.secondary),
          const SizedBox(width: 4),
          Text(
            label.toUpperCase(),
            style: Theme.of(context).textTheme.labelMedium,
          ),
        ],
      ),
    );
  }
}

class VerificationBadge extends StatelessWidget {
  const VerificationBadge({super.key, required this.state, this.confirmations});

  final CgVerificationState state;
  final int? confirmations;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    final (label, color, icon) = switch (state) {
      CgVerificationState.communityConfirmed => (
        confirmations == null
            ? 'Community confirmed'
            : 'Confirmed by $confirmations people',
        colors.verified,
        Icons.verified_outlined,
      ),
      CgVerificationState.recentlyConfirmed => (
        'Recently confirmed',
        colors.verified,
        Icons.verified,
      ),
      CgVerificationState.unverified => (
        'Unverified',
        colors.textSecondary,
        Icons.help_outline,
      ),
    };

    return Semantics(
      label: label,
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(icon, size: 16, color: color),
          const SizedBox(width: 4),
          Flexible(
            child: Text(
              label,
              style: Theme.of(
                context,
              ).textTheme.bodySmall?.copyWith(color: color),
            ),
          ),
        ],
      ),
    );
  }
}

class TrustBadge extends StatelessWidget {
  const TrustBadge({super.key, required this.tier});

  final CgTrustTier tier;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    final label = switch (tier) {
      CgTrustTier.newbie => 'New',
      CgTrustTier.reliable => 'Reliable',
      CgTrustTier.trusted => 'Trusted',
      CgTrustTier.highlyTrusted => 'Highly Trusted',
    };

    return Row(
      mainAxisSize: MainAxisSize.min,
      children: [
        Icon(Icons.shield_outlined, size: 16, color: colors.primary),
        const SizedBox(width: 4),
        Text(
          label,
          style: Theme.of(
            context,
          ).textTheme.labelMedium?.copyWith(color: colors.primary),
        ),
      ],
    );
  }
}
