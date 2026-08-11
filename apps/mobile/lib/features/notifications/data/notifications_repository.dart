import 'package:dio/dio.dart';

import 'package:citygen_mobile/features/notifications/domain/citizen_notification.dart';

class NotificationsRepository {
  NotificationsRepository(this._dio);

  final Dio _dio;

  Future<List<CitizenNotification>> fetchNotifications({
    bool unreadOnly = false,
  }) async {
    final response = await _dio.get<Map<String, dynamic>>(
      '/notifications',
      queryParameters: unreadOnly ? {'unread': 1} : null,
    );

    final items = (response.data?['data'] as List<dynamic>? ?? [])
        .cast<Map<String, dynamic>>();

    return items.map(CitizenNotification.fromJson).toList(growable: false);
  }

  Future<void> markRead({List<String>? uuids, bool all = false}) async {
    await _dio.post<Map<String, dynamic>>(
      '/notifications/read',
      data: {
        if (uuids != null) 'uuids': uuids,
        if (all) 'all': true,
      },
    );
  }

  Future<NotificationPreferences> fetchPreferences() async {
    final response = await _dio.get<Map<String, dynamic>>(
      '/notification-preferences',
    );

    return NotificationPreferences.fromJson(
      response.data!['data'] as Map<String, dynamic>,
    );
  }

  Future<NotificationPreferences> updatePreferences({
    bool? comments,
    bool? pushEnabled,
  }) async {
    final response = await _dio.patch<Map<String, dynamic>>(
      '/notification-preferences',
      data: {
        if (comments != null) 'comments': comments,
        if (pushEnabled != null) 'push_enabled': pushEnabled,
      },
    );

    return NotificationPreferences.fromJson(
      response.data!['data'] as Map<String, dynamic>,
    );
  }

  Future<void> registerPushToken({
    required String token,
    required String platform,
  }) async {
    await _dio.post<Map<String, dynamic>>(
      '/devices/push-tokens',
      data: {
        'token': token,
        'platform': platform,
      },
    );
  }
}
