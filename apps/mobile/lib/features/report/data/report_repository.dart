import 'package:dio/dio.dart';
import 'package:image_picker/image_picker.dart';

import 'package:citygen_mobile/core/design/tokens/cg_enums.dart';
import 'package:citygen_mobile/core/location/user_position.dart';
import 'package:citygen_mobile/features/map/domain/map_coordinate_mapper.dart';
import 'package:citygen_mobile/features/report/domain/duplicate_check_result.dart';
import 'package:citygen_mobile/features/report/domain/report_detail.dart';
import 'package:citygen_mobile/features/report/domain/report_submission.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

class ReportRepository {
  ReportRepository(this._dio);

  final Dio _dio;

  Future<DuplicateCheckResult> checkDuplicates({
    required String categorySlug,
    required double latitude,
    required double longitude,
    String? description,
  }) async {
    final response = await _dio.post<Map<String, dynamic>>(
      '/reports/duplicate-check',
      data: {
        'category_slug': categorySlug,
        'latitude': latitude,
        'longitude': longitude,
        if (description != null && description.isNotEmpty) 'description': description,
      },
    );

    final data = response.data?['data'] as Map<String, dynamic>? ?? {};
    final candidates = (data['candidates'] as List<dynamic>? ?? [])
        .cast<Map<String, dynamic>>();

    return DuplicateCheckResult(
      hasDuplicates: data['has_duplicates'] as bool? ?? false,
      candidates: candidates.map(SubmittedReport.fromJson).toList(),
      aiDuplicateRisk: (data['ai_duplicate_risk'] as num?)?.toInt(),
    );
  }

  Future<ReportDetail> fetchReportDetail(String reportUuid) async {
    final response = await _dio.get<Map<String, dynamic>>(
      '/reports/$reportUuid',
    );

    return ReportDetail.fromJson(
      response.data?['data'] as Map<String, dynamic>,
    );
  }

  Future<List<ReportComment>> fetchComments(String reportUuid) async {
    final response = await _dio.get<Map<String, dynamic>>(
      '/reports/$reportUuid/comments',
    );

    final items = (response.data?['data'] as List<dynamic>? ?? [])
        .cast<Map<String, dynamic>>();

    return items.map(ReportComment.fromJson).toList(growable: false);
  }

  Future<ReportComment> createComment({
    required String reportUuid,
    required String body,
  }) async {
    final response = await _dio.post<Map<String, dynamic>>(
      '/reports/$reportUuid/comments',
      data: {'body': body},
    );

    return ReportComment.fromJson(
      response.data?['data'] as Map<String, dynamic>,
    );
  }

  Future<ReportComment> updateComment({
    required String commentUuid,
    required String body,
  }) async {
    final response = await _dio.patch<Map<String, dynamic>>(
      '/comments/$commentUuid',
      data: {'body': body},
    );

    return ReportComment.fromJson(
      response.data?['data'] as Map<String, dynamic>,
    );
  }

  Future<void> deleteComment(String commentUuid) async {
    await _dio.delete<void>('/comments/$commentUuid');
  }

  Future<VerificationSubmitResult> verifyReport({
    required String reportUuid,
    required bool stillThere,
    double? latitude,
    double? longitude,
  }) async {
    final response = await _dio.post<Map<String, dynamic>>(
      '/reports/$reportUuid/verifications',
      data: {
        'response': stillThere ? 'still_there' : 'not_there',
        if (latitude != null) 'latitude': latitude,
        if (longitude != null) 'longitude': longitude,
      },
    );

    final data = response.data?['data'] as Map<String, dynamic>? ?? {};
    final meta = response.data?['meta'] as Map<String, dynamic>? ?? {};

    return VerificationSubmitResult(
      confirmations: data['confirmations'] as int? ?? 0,
      xpAwarded: meta['xp_awarded'] as int? ?? 5,
    );
  }

  Future<ReportCreateResult> createReport({
    required String categorySlug,
    required CgSeverity severity,
    required double latitude,
    required double longitude,
    double? locationAccuracy,
    String? description,
    required bool mediaAttached,
    String? linkedPrimaryUuid,
  }) async {
    final response = await _dio.post<Map<String, dynamic>>(
      '/reports',
      data: {
        'category_slug': categorySlug,
        'severity': severity.name,
        'latitude': latitude,
        'longitude': longitude,
        ...? (locationAccuracy != null
            ? {'location_accuracy': locationAccuracy}
            : null),
        ...? (description?.isNotEmpty ?? false
            ? {'description': description}
            : null),
        'media_attached': mediaAttached,
        ...? (linkedPrimaryUuid != null
            ? {'linked_primary_uuid': linkedPrimaryUuid}
            : null),
      },
    );

    return ReportCreateResult(
      report: SubmittedReport.fromJson(
        response.data?['data'] as Map<String, dynamic>,
      ),
      xpAwarded: (response.data?['meta'] as Map<String, dynamic>?)?['xp_awarded'] as int? ?? 10,
    );
  }

  Future<void> uploadReportMedia({
    required String reportUuid,
    required XFile file,
  }) async {
    final formData = FormData.fromMap({
      'file': await MultipartFile.fromFile(
        file.path,
        filename: file.name,
      ),
      'media_type': 'photo',
    });

    await _dio.post<Map<String, dynamic>>(
      '/reports/$reportUuid/media',
      data: formData,
      options: Options(contentType: 'multipart/form-data'),
    );
  }

  CivicReport toMapReport({
    required SubmittedReport report,
    required UserPosition center,
    String reporterName = 'You',
  }) {
    final normalizedLat = 0.5 +
        ((report.latitude - center.latitude) / MapCoordinateMapper.spanDegrees);
    final normalizedLng = 0.5 +
        ((report.longitude - center.longitude) / MapCoordinateMapper.spanDegrees);

    return CivicReport(
      id: report.uuid,
      categoryId: report.categorySlug,
      categoryName: report.categoryName,
      iconKey: report.iconKey,
      severity: _severityFromApi(report.severity),
      lat: normalizedLat.clamp(0.0, 1.0),
      lng: normalizedLng.clamp(0.0, 1.0),
      latitude: report.latitude,
      longitude: report.longitude,
      reportedAt: report.createdAt ?? DateTime.now(),
      confirmations: 0,
      distanceMeters: 0,
      description: report.description,
      reporterName: reporterName,
    );
  }

  CgSeverity _severityFromApi(String value) {
    return switch (value) {
      'low' => CgSeverity.low,
      'high' => CgSeverity.high,
      'critical' => CgSeverity.critical,
      _ => CgSeverity.medium,
    };
  }
}
