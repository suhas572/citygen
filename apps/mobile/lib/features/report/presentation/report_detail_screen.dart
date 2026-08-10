import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/shared/mock/models.dart';
import 'package:citygen_mobile/shared/mock/providers.dart';

class ReportDetailScreen extends ConsumerWidget {
  const ReportDetailScreen({super.key, required this.reportId});

  final String reportId;

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final reports = ref.watch(reportsProvider);
    CivicReport? report;
    for (final item in reports) {
      if (item.id == reportId) {
        report = item;
        break;
      }
    }
    if (report == null) {
      return Scaffold(
        appBar: AppBar(title: const Text('Report')),
        body: const ErrorState(
          title: 'Report not found',
          message: 'It may have expired or been removed.',
        ),
      );
    }

    final colors = context.cgColors;
    return Scaffold(
      appBar: AppBar(title: Text(report.categoryName)),
      body: ListView(
        padding: const EdgeInsets.all(CgSpacing.lg),
        children: [
          AspectRatio(
            aspectRatio: 16 / 9,
            child: Container(
              decoration: BoxDecoration(
                color: colors.surfaceOverlay,
                borderRadius: BorderRadius.circular(CgRadius.lg),
                border: Border.all(color: colors.borderSubtle),
              ),
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Icon(
                    ReportMarker.iconForKey(report.iconKey),
                    size: 40,
                    color: colors.secondary,
                  ),
                  const SizedBox(height: CgSpacing.xs),
                  Text(
                    'Evidence preview',
                    style: Theme.of(context).textTheme.bodySmall,
                  ),
                ],
              ),
            ),
          ),
          const SizedBox(height: CgSpacing.md),
          Wrap(
            spacing: CgSpacing.xs,
            runSpacing: CgSpacing.xs,
            children: [
              HazardBadge(label: report.categoryName),
              SeverityBadge(severity: report.severity),
            ],
          ),
          const SizedBox(height: CgSpacing.sm),
          Text(
            '${report.timeAgoLabel} · ${report.distanceLabel}',
            style: Theme.of(
              context,
            ).textTheme.bodyMedium?.copyWith(color: colors.textSecondary),
          ),
          const SizedBox(height: CgSpacing.sm),
          VerificationBadge(
            state: report.verification,
            confirmations: report.confirmations > 0
                ? report.confirmations
                : null,
          ),
          const SizedBox(height: CgSpacing.md),
          if (report.description != null) ...[
            Text(
              report.description!,
              style: Theme.of(context).textTheme.bodyLarge,
            ),
            const SizedBox(height: CgSpacing.md),
          ],
          Row(
            children: [
              UserAvatar(name: report.reporterName),
              const SizedBox(width: CgSpacing.sm),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      'Reported by ${report.reporterName}',
                      style: Theme.of(context).textTheme.titleMedium,
                    ),
                    TrustBadge(tier: report.reporterTrust),
                  ],
                ),
              ),
            ],
          ),
          const SizedBox(height: CgSpacing.lg),
          Text(
            'Is this still there?',
            style: Theme.of(context).textTheme.titleLarge,
          ),
          const SizedBox(height: CgSpacing.sm),
          Row(
            children: [
              Expanded(
                child: PrimaryButton(
                  label: 'Yes',
                  onPressed: () {
                    ref
                        .read(reportsProvider.notifier)
                        .verify(report!.id, stillThere: true);
                    ref.read(lastXpToastProvider.notifier).state = 5;
                    ScaffoldMessenger.of(context).showSnackBar(
                      const SnackBar(
                        content: Text('Thanks for confirming · +5 XP'),
                      ),
                    );
                  },
                ),
              ),
              const SizedBox(width: CgSpacing.xs),
              Expanded(
                child: SecondaryButton(
                  label: 'No',
                  onPressed: () {
                    ref
                        .read(reportsProvider.notifier)
                        .verify(report!.id, stillThere: false);
                    ScaffoldMessenger.of(context).showSnackBar(
                      const SnackBar(
                        content: Text('Thanks — we’ll update this report'),
                      ),
                    );
                  },
                ),
              ),
            ],
          ),
          const SizedBox(height: CgSpacing.lg),
          Text('Comments', style: Theme.of(context).textTheme.titleLarge),
          const SizedBox(height: CgSpacing.sm),
          if (report.comments.isEmpty)
            Text(
              'No comments yet. Keep it useful — not a social feed.',
              style: Theme.of(
                context,
              ).textTheme.bodyMedium?.copyWith(color: colors.textSecondary),
            )
          else
            ...report.comments.map(
              (comment) => ListTile(
                contentPadding: EdgeInsets.zero,
                title: Text(
                  comment.author,
                  style: Theme.of(context).textTheme.titleMedium,
                ),
                subtitle: Text(comment.body),
              ),
            ),
        ],
      ),
    );
  }
}
