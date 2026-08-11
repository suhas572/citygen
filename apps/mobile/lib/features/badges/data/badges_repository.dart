import 'package:dio/dio.dart';

import 'package:citygen_mobile/features/badges/domain/citizen_badge.dart';

class BadgesRepository {
  BadgesRepository(this._dio);

  final Dio _dio;

  Future<List<CitizenBadge>> fetchBadges() async {
    final response = await _dio.get<Map<String, dynamic>>('/badges');
    final items = (response.data?['data'] as List<dynamic>? ?? [])
        .cast<Map<String, dynamic>>();

    return items.map(CitizenBadge.fromJson).toList(growable: false);
  }
}
