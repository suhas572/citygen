import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/shared/mock/models.dart';
import 'package:citygen_mobile/shared/mock/providers.dart';

class ReportPreviewSheet extends ConsumerWidget {
  const ReportPreviewSheet({super.key, required this.reportId});

  final String reportId;

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final reports = ref.watch(reportsProvider);
    CivicReport? found;
    for (final report in reports) {
      if (report.id == reportId) {
        found = report;
        break;
      }
    }
    if (found == null) {
      return const Padding(
        padding: EdgeInsets.all(CgSpacing.lg),
        child: ErrorState(
          title: 'Report unavailable',
          message: 'It may have been removed.',
        ),
      );
    }
    final report = found;

    return Padding(
      padding: const EdgeInsets.fromLTRB(
        CgSpacing.lg,
        0,
        CgSpacing.lg,
        CgSpacing.lg,
      ),
      child: ReportCard(
        category: report.categoryName,
        severity: report.severity,
        timeAgo: report.timeAgoLabel,
        distanceLabel: report.distanceLabel,
        confirmations: report.confirmations,
        onStillThere: () {
          ref
              .read(reportsProvider.notifier)
              .verify(report.id, stillThere: true);
          ref.read(lastXpToastProvider.notifier).state = 5;
          Navigator.pop(context);
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(content: Text('Thanks for confirming · +5 XP')),
          );
        },
        onView: () {
          Navigator.pop(context);
          context.push('/reports/${report.id}');
        },
      ),
    );
  }
}
