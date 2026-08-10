import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/core/network/auth_network_image.dart';
import 'package:citygen_mobile/features/report/application/report_detail_controller.dart';
import 'package:citygen_mobile/features/report/application/report_verification_controller.dart';
import 'package:citygen_mobile/features/report/domain/report_detail.dart';
import 'package:citygen_mobile/shared/mock/models.dart';
import 'package:citygen_mobile/shared/mock/providers.dart';

class ReportPreviewSheet extends ConsumerWidget {
  const ReportPreviewSheet({super.key, required this.reportId});

  final String reportId;

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final report = _findReport(ref.watch(reportsProvider), reportId);
    final detailAsync = ref.watch(reportDetailControllerProvider(reportId));
    final photoUrl = detailAsync.valueOrNull?.primaryPhoto?.url;

    if (report == null && detailAsync.hasError) {
      return const Padding(
        padding: EdgeInsets.all(CgSpacing.lg),
        child: ErrorState(
          title: 'Report unavailable',
          message: 'It may have been removed.',
        ),
      );
    }

    final detail = detailAsync.valueOrNull;
    final resolved = report ?? (detail == null ? null : _fromDetail(detail));
    if (resolved == null) {
      return const Padding(
        padding: EdgeInsets.all(CgSpacing.lg),
        child: LoadingState(message: 'Loading report…'),
      );
    }

    return Padding(
      padding: const EdgeInsets.fromLTRB(
        CgSpacing.lg,
        0,
        CgSpacing.lg,
        CgSpacing.lg,
      ),
      child: Column(
        mainAxisSize: MainAxisSize.min,
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          if (photoUrl != null) ...[
            ClipRRect(
              borderRadius: BorderRadius.circular(CgRadius.md),
              child: AspectRatio(
                aspectRatio: 16 / 9,
                child: AuthNetworkImage(url: photoUrl),
              ),
            ),
            const SizedBox(height: CgSpacing.sm),
          ],
          ReportPreviewContent(
            category: resolved.categoryName,
            severity: resolved.severity,
            timeAgo: resolved.timeAgoLabel,
            distanceLabel: resolved.distanceLabel,
            confirmations: resolved.confirmations,
            onYes: () async {
              try {
                await ref.read(reportVerificationControllerProvider).verify(
                      reportId: resolved.id,
                      stillThere: true,
                    );
                ref.read(lastXpToastProvider.notifier).state = 5;
              } catch (_) {
                ref
                    .read(reportsNotifierProvider)
                    .verify(resolved.id, stillThere: true);
                ref.read(lastXpToastProvider.notifier).state = 5;
              }
              if (!context.mounted) return;
              Navigator.pop(context);
              ScaffoldMessenger.of(context).showSnackBar(
                const SnackBar(content: Text('Thanks for confirming · +5 XP')),
              );
            },
            onNo: () async {
              try {
                await ref.read(reportVerificationControllerProvider).verify(
                      reportId: resolved.id,
                      stillThere: false,
                    );
              } catch (_) {
                ref
                    .read(reportsNotifierProvider)
                    .verify(resolved.id, stillThere: false);
              }
              if (!context.mounted) return;
              Navigator.pop(context);
              ScaffoldMessenger.of(context).showSnackBar(
                const SnackBar(
                  content: Text('Thanks — we’ll update this report'),
                ),
              );
            },
            onViewDetails: () {
              Navigator.pop(context);
              context.push('/reports/${resolved.id}');
            },
          ),
        ],
      ),
    );
  }
}

CivicReport _fromDetail(ReportDetail detail) {
  return CivicReport(
    id: detail.uuid,
    categoryId: detail.categoryId,
    categoryName: detail.categoryName,
    iconKey: detail.iconKey,
    severity: detail.severity,
    lat: 0.5,
    lng: 0.5,
    latitude: detail.latitude,
    longitude: detail.longitude,
    reportedAt: detail.reportedAt,
    confirmations: detail.confirmations,
    distanceMeters: detail.distanceMeters ?? 0,
    description: detail.description,
    reporterName: detail.reporterDisplayName,
  );
}

CivicReport? _findReport(List<CivicReport> reports, String id) {
  for (final report in reports) {
    if (report.id == id) return report;
  }
  return null;
}
