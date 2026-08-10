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

  Future<void> addComment(String body) async {
    final current = state.valueOrNull;
    if (current == null) return;

    try {
      final comment = await ref.read(reportRepositoryProvider).createComment(
        reportUuid: arg,
        body: body,
      );
      state = AsyncData(
        current.copyWith(comments: [...current.comments, comment]),
      );
    } on DioException {
      await refresh();
      rethrow;
    }
  }

  Future<void> updateComment(String commentId, String body) async {
    final current = state.valueOrNull;
    if (current == null) return;

    final updated = await ref.read(reportRepositoryProvider).updateComment(
      commentUuid: commentId,
      body: body,
    );

    state = AsyncData(
      current.copyWith(
        comments: [
          for (final comment in current.comments)
            if (comment.id == commentId) updated else comment,
        ],
      ),
    );
  }

  Future<void> deleteComment(String commentId) async {
    final current = state.valueOrNull;
    if (current == null) return;

    await ref.read(reportRepositoryProvider).deleteComment(commentId);

    state = AsyncData(
      current.copyWith(
        comments: [
          for (final comment in current.comments)
            if (comment.id != commentId) comment,
        ],
      ),
    );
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
