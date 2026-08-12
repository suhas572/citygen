import 'package:dio/dio.dart';

import 'package:citygen_mobile/features/adopt/domain/adopt_models.dart';

class AdoptRepository {
  AdoptRepository(this._dio);

  final Dio _dio;

  Future<List<AdoptArea>> fetchAvailableAreas() async {
    final response = await _dio.get<Map<String, dynamic>>('/adopt-areas');
    final items = (response.data?['data'] as List<dynamic>? ?? [])
        .cast<Map<String, dynamic>>();

    return items.map(AdoptArea.fromJson).toList(growable: false);
  }

  Future<List<AdoptMembership>> fetchMine() async {
    final response = await _dio.get<Map<String, dynamic>>('/adopt-areas/mine');
    final items = (response.data?['data'] as List<dynamic>? ?? [])
        .cast<Map<String, dynamic>>();

    return items.map(AdoptMembership.fromJson).toList(growable: false);
  }

  Future<AdoptMembership> adoptArea(String areaUuid) async {
    final response = await _dio.post<Map<String, dynamic>>(
      '/adopt-areas/$areaUuid/adopt',
    );

    return AdoptMembership.fromJson(
      response.data?['data'] as Map<String, dynamic>? ?? {},
    );
  }

  Future<AdoptMembership> checkIn({
    required String membershipUuid,
    required double latitude,
    required double longitude,
  }) async {
    final response = await _dio.post<Map<String, dynamic>>(
      '/adopt-area-memberships/$membershipUuid/check-in',
      data: {
        'latitude': latitude,
        'longitude': longitude,
      },
    );

    return AdoptMembership.fromJson(
      response.data?['data'] as Map<String, dynamic>? ?? {},
    );
  }

  Future<AdoptMembership> abandon(String membershipUuid) async {
    final response = await _dio.post<Map<String, dynamic>>(
      '/adopt-area-memberships/$membershipUuid/abandon',
    );

    return AdoptMembership.fromJson(
      response.data?['data'] as Map<String, dynamic>? ?? {},
    );
  }
}
