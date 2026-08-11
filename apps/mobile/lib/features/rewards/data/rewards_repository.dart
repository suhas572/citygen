import 'package:dio/dio.dart';

import 'package:citygen_mobile/features/rewards/domain/rewards_models.dart';

class RewardsRepository {
  RewardsRepository(this._dio);

  final Dio _dio;

  Future<List<WeeklyChallenge>> fetchActiveChallenges() async {
    final response = await _dio.get<Map<String, dynamic>>('/challenges/active');
    final items = (response.data?['data'] as List<dynamic>? ?? [])
        .cast<Map<String, dynamic>>();

    return items.map(WeeklyChallenge.fromJson).toList(growable: false);
  }

  Future<CivicCoinBalance> fetchCoinBalance() async {
    final response = await _dio.get<Map<String, dynamic>>('/coins/balance');

    return CivicCoinBalance.fromJson(
      response.data?['data'] as Map<String, dynamic>? ?? {},
    );
  }
}
