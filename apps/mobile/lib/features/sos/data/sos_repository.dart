import 'package:dio/dio.dart';

import 'package:citygen_mobile/features/sos/domain/sos_models.dart';

class SosRepository {
  SosRepository(this._dio);

  final Dio _dio;

  Future<SosConfig> fetchConfig() async {
    final response = await _dio.get<Map<String, dynamic>>('/sos/config');

    return SosConfig.fromJson(
      response.data?['data'] as Map<String, dynamic>? ?? {},
    );
  }

  Future<List<SosEvent>> fetchMine() async {
    final response = await _dio.get<Map<String, dynamic>>('/sos/mine');
    final items = (response.data?['data'] as List<dynamic>? ?? [])
        .cast<Map<String, dynamic>>();

    return items.map(SosEvent.fromJson).toList(growable: false);
  }

  Future<SosEvent> createEvent({
    required String sosType,
    required double latitude,
    required double longitude,
    double? locationAccuracy,
    String? description,
  }) async {
    final response = await _dio.post<Map<String, dynamic>>(
      '/sos',
      data: {
        'sos_type': sosType,
        'latitude': latitude,
        'longitude': longitude,
        if (locationAccuracy != null) 'location_accuracy': locationAccuracy,
        if (description != null && description.isNotEmpty) 'description': description,
      },
    );

    return SosEvent.fromJson(
      response.data?['data'] as Map<String, dynamic>? ?? {},
    );
  }
}
