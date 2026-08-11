import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/network/dio_provider.dart';
import 'package:citygen_mobile/features/badges/data/badges_repository.dart';
import 'package:citygen_mobile/features/badges/domain/citizen_badge.dart';
import 'package:citygen_mobile/shared/mock/mock_city.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

final badgesRepositoryProvider = Provider<BadgesRepository>((ref) {
  return BadgesRepository(ref.watch(dioProvider));
});

class BadgesController extends AsyncNotifier<List<BadgeInfo>> {
  @override
  Future<List<BadgeInfo>> build() async {
    return _load();
  }

  Future<void> refresh() async {
    state = const AsyncLoading();
    state = await AsyncValue.guard(_load);
  }

  Future<List<BadgeInfo>> _load() async {
    try {
      final badges = await ref.read(badgesRepositoryProvider).fetchBadges();

      if (badges.isEmpty) {
        return List.unmodifiable(MockCity.profile.badges);
      }

      return badges.map((badge) => badge.toBadgeInfo()).toList(growable: false);
    } catch (_) {
      return List.unmodifiable(MockCity.profile.badges);
    }
  }
}

final badgesControllerProvider =
    AsyncNotifierProvider<BadgesController, List<BadgeInfo>>(
      BadgesController.new,
    );
