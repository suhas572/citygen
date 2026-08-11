import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/network/dio_provider.dart';
import 'package:citygen_mobile/features/notifications/data/notifications_repository.dart';
import 'package:citygen_mobile/features/notifications/domain/citizen_notification.dart';
import 'package:citygen_mobile/shared/mock/mock_city.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

final notificationsRepositoryProvider = Provider<NotificationsRepository>((ref) {
  return NotificationsRepository(ref.watch(dioProvider));
});

class NotificationsController extends AsyncNotifier<List<ActivityItem>> {
  @override
  Future<List<ActivityItem>> build() async {
    return _load();
  }

  Future<void> refresh() async {
    state = const AsyncLoading();
    state = await AsyncValue.guard(_load);
  }

  Future<void> markAllRead() async {
    try {
      await ref.read(notificationsRepositoryProvider).markRead(all: true);
    } catch (_) {}

    await refresh();
  }

  Future<List<ActivityItem>> _load() async {
    try {
      final notifications = await ref
          .read(notificationsRepositoryProvider)
          .fetchNotifications();

      if (notifications.isEmpty) {
        return MockCity.activity();
      }

      return notifications.map(_toActivityItem).toList(growable: false);
    } catch (_) {
      return MockCity.activity();
    }
  }

  ActivityItem _toActivityItem(CitizenNotification notification) {
    return ActivityItem(
      id: notification.uuid,
      title: notification.title,
      subtitle: notification.body ?? '',
      createdAt: notification.createdAt,
      kind: _kindForType(notification.type),
    );
  }

  ActivityKind _kindForType(String type) {
    return switch (type) {
      'comment' => ActivityKind.comment,
      'verification_request' => ActivityKind.verificationRequest,
      'report_update' => ActivityKind.myReport,
      'resolution' => ActivityKind.resolution,
      'badge' => ActivityKind.achievement,
      _ => ActivityKind.notification,
    };
  }
}

final notificationsControllerProvider =
    AsyncNotifierProvider<NotificationsController, List<ActivityItem>>(
      NotificationsController.new,
    );
