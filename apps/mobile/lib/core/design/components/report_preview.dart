import 'package:flutter/material.dart';

import '../tokens/cg_colors.dart';
import '../tokens/cg_enums.dart';
import '../tokens/cg_spacing.dart';
import 'badges.dart';
import 'buttons.dart';

/// Quick hazard preview — enough to understand and leave.
class ReportPreviewContent extends StatelessWidget {
  const ReportPreviewContent({
    super.key,
    required this.category,
    required this.severity,
    required this.timeAgo,
    required this.distanceLabel,
    required this.confirmations,
    this.onYes,
    this.onNo,
    this.onViewDetails,
  });

  final String category;
  final CgSeverity severity;
  final String timeAgo;
  final String distanceLabel;
  final int confirmations;
  final VoidCallback? onYes;
  final VoidCallback? onNo;
  final VoidCallback? onViewDetails;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    return Semantics(
      container: true,
      label:
          '$category, ${severity.name} severity, reported $timeAgo, $distanceLabel',
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        mainAxisSize: MainAxisSize.min,
        children: [
          Text(
            category.toUpperCase(),
            style: Theme.of(context).textTheme.titleLarge,
          ),
          const SizedBox(height: CgSpacing.xs),
          SeverityBadge(severity: severity),
          const SizedBox(height: CgSpacing.sm),
          Text(
            'Reported $timeAgo',
            style: Theme.of(context).textTheme.bodyLarge,
          ),
          Text(
            distanceLabel,
            style: Theme.of(
              context,
            ).textTheme.bodyMedium?.copyWith(color: colors.textSecondary),
          ),
          if (confirmations > 0) ...[
            const SizedBox(height: CgSpacing.xs),
            VerificationBadge(
              state: CgVerificationState.communityConfirmed,
              confirmations: confirmations,
            ),
          ],
          if (onYes != null || onNo != null) ...[
            const SizedBox(height: CgSpacing.lg),
            Text(
              'Is this still there?',
              style: Theme.of(context).textTheme.titleMedium,
            ),
            const SizedBox(height: CgSpacing.sm),
            Row(
              children: [
                if (onYes != null)
                  Expanded(
                    child: PrimaryButton(label: 'Yes', onPressed: onYes),
                  ),
                if (onYes != null && onNo != null)
                  const SizedBox(width: CgSpacing.xs),
                if (onNo != null)
                  Expanded(
                    child: SecondaryButton(label: 'No', onPressed: onNo),
                  ),
              ],
            ),
          ],
          if (onViewDetails != null) ...[
            const SizedBox(height: CgSpacing.sm),
            Center(
              child: TextButton(
                onPressed: onViewDetails,
                child: const Text('View details'),
              ),
            ),
          ],
        ],
      ),
    );
  }
}
