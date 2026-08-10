import 'package:dio/dio.dart';

import 'package:citygen_mobile/core/design/tokens/cg_enums.dart';
import 'package:citygen_mobile/core/location/user_position.dart';
import 'package:citygen_mobile/features/map/domain/map_coordinate_mapper.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

class MapReportsRepository {
  MapReportsRepository(this._dio);

  final Dio _dio;

  Future<List<CivicReport>> fetchNearby({
    required double latitude,
    required double longitude,
    int? radiusMeters,
    List<String>? categorySlugs,
    List<CgSeverity>? severities,
  }) async {
    final response = await _dio.get<Map<String, dynamic>>(
      '/reports/nearby',
      queryParameters: {
        'latitude': latitude,
        'longitude': longitude,
        if (radiusMeters != null) 'radius_meters': radiusMeters,
        if (categorySlugs != null && categorySlugs.isNotEmpty)
          'category_slugs': categorySlugs,
        if (severities != null && severities.isNotEmpty)
          'severities': severities.map((severity) => severity.name).toList(),
      },
    );

    final items = (response.data?['data'] as List<dynamic>? ?? [])
        .cast<Map<String, dynamic>>();

    final center = UserPosition(latitude: latitude, longitude: longitude);

    return items
        .map((item) => MapReportMapper.fromApiJson(item, center: center))
        .toList(growable: false);
  }
}

abstract final class MapReportMapper {
  static CivicReport fromApiJson(
    Map<String, dynamic> json, {
    required UserPosition center,
  }) {
    final category = json['category'] as Map<String, dynamic>? ?? {};
    final location = json['location'] as Map<String, dynamic>? ?? {};
    final latitude = (location['latitude'] as num).toDouble();
    final longitude = (location['longitude'] as num).toDouble();
    final normalizedLat = 0.5 +
        ((latitude - center.latitude) / MapCoordinateMapper.spanDegrees);
    final normalizedLng = 0.5 +
        ((longitude - center.longitude) / MapCoordinateMapper.spanDegrees);

    return CivicReport(
      id: json['uuid'] as String,
      categoryId: category['slug'] as String? ?? category['id'] as String,
      categoryName: category['name'] as String? ?? 'Report',
      iconKey: category['icon_key'] as String? ?? 'other',
      severity: _severityFromApi(json['severity'] as String?),
      lat: normalizedLat.clamp(0.0, 1.0),
      lng: normalizedLng.clamp(0.0, 1.0),
      latitude: latitude,
      longitude: longitude,
      reportedAt: DateTime.tryParse(json['created_at'] as String? ?? '') ??
          DateTime.now(),
      distanceMeters: json['distance_meters'] as int? ?? 0,
      confirmations: json['confirmations'] as int? ?? 0,
      description: json['description'] as String?,
      status: _statusFromApi(json['status'] as String?),
    );
  }

  static CgSeverity _severityFromApi(String? value) {
    return switch (value) {
      'low' => CgSeverity.low,
      'high' => CgSeverity.high,
      'critical' => CgSeverity.critical,
      _ => CgSeverity.medium,
    };
  }

  static CgReportMarkerStatus _statusFromApi(String? value) {
    return switch (value) {
      'community_verified' => CgReportMarkerStatus.confirmed,
      'needs_verification' => CgReportMarkerStatus.needsVerification,
      'resolved' => CgReportMarkerStatus.resolved,
      _ => CgReportMarkerStatus.active,
    };
  }
}
