import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/features/report/application/report_repository_provider.dart';
import 'package:citygen_mobile/features/report/domain/report_detail.dart';
import 'package:citygen_mobile/shared/mock/providers.dart';

final reportDetailControllerProvider = AsyncNotifierProvider.family<
    ReportDetailController, ReportDetail, String>(
  ReportDetailController.new,
);

class ReportDetailController extends FamilyAsyncNotifier<ReportDetail, String> {
  @override
  Future<ReportDetail> build(String reportId) async {
    return _load(reportId);
  }

  Future<void> refresh() async {
    state = const AsyncLoading();
    state = await AsyncValue.guard(() => _load(arg));
  }

  Future<ReportDetail> _load(String reportId) async {
    try {
      return await ref
          .read(reportRepositoryProvider)
          .fetchReportDetail(reportId);
    } on DioException {
      final reports = ref.read(reportsProvider);
      for (final report in reports) {
        if (report.id == reportId) {
          return ReportDetail.fromCivicReport(report);
        }
      }
      rethrow;
    }
  }
}
