import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/core/network/auth_network_image.dart';
import 'package:citygen_mobile/features/report/application/report_detail_controller.dart';
import 'package:citygen_mobile/features/report/domain/report_detail.dart';
import 'package:citygen_mobile/shared/mock/providers.dart';

class ReportDetailScreen extends ConsumerWidget {
  const ReportDetailScreen({super.key, required this.reportId});

  final String reportId;

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final detailAsync = ref.watch(reportDetailControllerProvider(reportId));

    return detailAsync.when(
      loading: () => Scaffold(
        appBar: AppBar(title: const Text('Report')),
        body: const LoadingState(message: 'Loading report…'),
      ),
      error: (_, __) => Scaffold(
        appBar: AppBar(title: const Text('Report')),
        body: const ErrorState(
          title: 'Report not found',
          message: 'It may have expired or been removed.',
        ),
      ),
      data: (report) => _ReportDetailBody(report: report),
    );
  }
}

class _ReportDetailBody extends ConsumerWidget {
  const _ReportDetailBody({required this.report});

  final ReportDetail report;

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final colors = context.cgColors;
    final photo = report.primaryPhoto;

    return Scaffold(
      appBar: AppBar(title: Text(report.categoryName)),
      body: ListView(
        padding: const EdgeInsets.all(CgSpacing.lg),
        children: [
          AspectRatio(
            aspectRatio: 16 / 9,
            child: ClipRRect(
              borderRadius: BorderRadius.circular(CgRadius.lg),
              child: photo?.url != null
                  ? AuthNetworkImage(
                      url: photo!.url!,
                      errorBuilder: (_, __, ___) => _EvidencePlaceholder(
                        iconKey: report.iconKey,
                      ),
                    )
                  : _EvidencePlaceholder(iconKey: report.iconKey),
            ),
          ),
          const SizedBox(height: CgSpacing.md),
          Wrap(
            spacing: CgSpacing.xs,
            runSpacing: CgSpacing.xs,
            children: [
              HazardBadge(label: report.categoryName),
              SeverityBadge(severity: report.severity),
              HazardBadge(label: report.citizenStatusLabel),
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
              UserAvatar(name: report.reporterDisplayName),
              const SizedBox(width: CgSpacing.sm),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      'Reported by ${report.reporterDisplayName}',
                      style: Theme.of(context).textTheme.titleMedium,
                    ),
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
                        .read(reportsNotifierProvider)
                        .verify(report.uuid, stillThere: true);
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
                        .read(reportsNotifierProvider)
                        .verify(report.uuid, stillThere: false);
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

class _EvidencePlaceholder extends StatelessWidget {
  const _EvidencePlaceholder({required this.iconKey});

  final String iconKey;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    return Container(
      decoration: BoxDecoration(
        color: colors.surfaceOverlay,
        border: Border.all(color: colors.borderSubtle),
      ),
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Icon(
            ReportMarker.iconForKey(iconKey),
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
    );
  }
}
