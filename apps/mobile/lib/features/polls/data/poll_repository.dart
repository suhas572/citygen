import 'package:dio/dio.dart';

import 'package:citygen_mobile/features/polls/domain/poll_models.dart';

class PollRepository {
  PollRepository(this._dio);

  final Dio _dio;

  Future<List<CivicPoll>> fetchActivePolls() async {
    final response = await _dio.get<Map<String, dynamic>>('/polls/active');
    final items = (response.data?['data'] as List<dynamic>? ?? [])
        .cast<Map<String, dynamic>>();

    return items.map(CivicPoll.fromJson).toList(growable: false);
  }

  Future<CivicPoll> fetchPoll(String pollUuid) async {
    final response = await _dio.get<Map<String, dynamic>>('/polls/$pollUuid');

    return CivicPoll.fromJson(
      response.data?['data'] as Map<String, dynamic>? ?? {},
    );
  }

  Future<CivicPoll> vote({
    required String pollUuid,
    required String optionUuid,
  }) async {
    final response = await _dio.post<Map<String, dynamic>>(
      '/polls/$pollUuid/vote',
      data: {'option_uuid': optionUuid},
    );

    return CivicPoll.fromJson(
      response.data?['data'] as Map<String, dynamic>? ?? {},
    );
  }
}
