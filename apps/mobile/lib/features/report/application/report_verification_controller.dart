import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/features/map/application/location_controller.dart';
import 'package:citygen_mobile/features/report/application/report_detail_controller.dart';
import 'package:citygen_mobile/features/report/application/report_repository_provider.dart';
import 'package:citygen_mobile/features/report/domain/report_submission.dart';
import 'package:citygen_mobile/shared/mock/providers.dart';

final reportVerificationControllerProvider = Provider<ReportVerificationController>((ref) {
  return ReportVerificationController(ref);
});

class ReportVerificationController {
  ReportVerificationController(this._ref);

  final Ref _ref;

  Future<VerificationSubmitResult> verify({
    required String reportId,
    required bool stillThere,
  }) async {
    final location = _ref.read(locationControllerProvider);
    final latitude = location.hasFix ? location.position.latitude : null;
    final longitude = location.hasFix ? location.position.longitude : null;

    try {
      final result = await _ref.read(reportRepositoryProvider).verifyReport(
        reportUuid: reportId,
        stillThere: stillThere,
        latitude: latitude,
        longitude: longitude,
      );

      _ref.read(reportsNotifierProvider).applyVerification(
        reportId,
        stillThere: stillThere,
        confirmations: result.confirmations,
      );

      final detail = _ref.read(reportDetailControllerProvider(reportId)).valueOrNull;
      if (detail != null) {
        await _ref
            .read(reportDetailControllerProvider(reportId).notifier)
            .refresh();
      }

      return result;
    } on DioException {
      _ref.read(reportsNotifierProvider).verify(reportId, stillThere: stillThere);
      rethrow;
    }
  }
}
