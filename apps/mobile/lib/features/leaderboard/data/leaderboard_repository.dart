import 'package:dio/dio.dart';

import 'package:citygen_mobile/features/leaderboard/domain/leaderboard_snapshot.dart';

class LeaderboardRepository {
  LeaderboardRepository(this._dio);

  final Dio _dio;

  Future<LeaderboardSnapshot> fetchLeaderboard({
    required LeaderboardPeriod period,
  }) async {
    final response = await _dio.get<Map<String, dynamic>>(
      '/leaderboards',
      queryParameters: {'period': period.apiValue},
    );

    return LeaderboardSnapshot.fromJson(
      response.data?['data'] as Map<String, dynamic>? ?? {},
      period,
    );
  }
}
