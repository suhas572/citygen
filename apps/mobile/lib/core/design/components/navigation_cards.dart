import 'package:flutter/material.dart';

import '../tokens/cg_colors.dart';
import '../tokens/cg_spacing.dart';
import 'buttons.dart';

/// Interactive safer-route offer — allowed card because it is an action container.
class SaferRouteCard extends StatelessWidget {
  const SaferRouteCard({
    super.key,
    required this.hazardsAvoided,
    required this.extraMinutes,
    required this.onUseSafer,
    required this.onKeepFastest,
  });

  final int hazardsAvoided;
  final int extraMinutes;
  final VoidCallback onUseSafer;
  final VoidCallback onKeepFastest;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    return Semantics(
      container: true,
      label:
          'Safer route available. Avoids $hazardsAvoided hazards. Adds $extraMinutes minutes.',
      child: Container(
        padding: const EdgeInsets.all(CgSpacing.md),
        decoration: BoxDecoration(
          color: colors.surfaceElevated,
          borderRadius: BorderRadius.circular(CgRadius.lg),
          border: Border.all(color: colors.saferRoute.withValues(alpha: 0.45)),
          boxShadow: [
            BoxShadow(
              color: colors.scrim,
              blurRadius: 16,
              offset: const Offset(0, 8),
            ),
          ],
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Icon(Icons.alt_route, color: colors.saferRoute),
                const SizedBox(width: CgSpacing.xs),
                Expanded(
                  child: Text(
                    'Safer route available',
                    style: Theme.of(context).textTheme.titleLarge,
                  ),
                ),
              ],
            ),
            const SizedBox(height: CgSpacing.xs),
            Text(
              'Avoids $hazardsAvoided road hazards',
              style: Theme.of(
                context,
              ).textTheme.bodyMedium?.copyWith(color: colors.textSecondary),
            ),
            Text(
              extraMinutes == 0 ? 'Same time' : '+$extraMinutes min',
              style: Theme.of(
                context,
              ).textTheme.titleMedium?.copyWith(color: colors.saferRoute),
            ),
            const SizedBox(height: CgSpacing.md),
            PrimaryButton(label: 'Use safer route', onPressed: onUseSafer),
            const SizedBox(height: CgSpacing.xs),
            SecondaryButton(label: 'Keep fastest', onPressed: onKeepFastest),
          ],
        ),
      ),
    );
  }
}

class NavigationInstructionCard extends StatelessWidget {
  const NavigationInstructionCard({
    super.key,
    required this.instruction,
    required this.distanceLabel,
    required this.etaLabel,
  });

  final String instruction;
  final String distanceLabel;
  final String etaLabel;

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
      child: Row(
        children: [
          Icon(Icons.turn_right, color: colors.navigationRoute, size: 32),
          const SizedBox(width: CgSpacing.sm),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  instruction,
                  style: Theme.of(context).textTheme.titleMedium,
                ),
                Text(
                  '$distanceLabel · ETA $etaLabel',
                  style: Theme.of(context).textTheme.bodySmall,
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}
