import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/network/dio_provider.dart';
import 'package:citygen_mobile/features/leaderboard/data/leaderboard_repository.dart';
import 'package:citygen_mobile/features/leaderboard/domain/leaderboard_snapshot.dart';
import 'package:citygen_mobile/shared/mock/mock_city.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

final leaderboardRepositoryProvider = Provider<LeaderboardRepository>((ref) {
  return LeaderboardRepository(ref.watch(dioProvider));
});

class LeaderboardController extends FamilyAsyncNotifier<LeaderboardSnapshot, LeaderboardPeriod> {
  @override
  Future<LeaderboardSnapshot> build(LeaderboardPeriod period) async {
    return _load(period);
  }

  Future<void> refresh() async {
    final period = arg;
    state = const AsyncLoading();
    state = await AsyncValue.guard(() => _load(period));
  }

  Future<LeaderboardSnapshot> _load(LeaderboardPeriod period) async {
    try {
      return await ref.read(leaderboardRepositoryProvider).fetchLeaderboard(
        period: period,
      );
    } catch (_) {
      return LeaderboardSnapshot(
        period: period,
        entries: List.unmodifiable(MockCity.leaderboard),
        currentUserRank: MockCity.profile.leaderboardRank,
      );
    }
  }
}

final leaderboardControllerProvider = AsyncNotifierProvider.family<
    LeaderboardController,
    LeaderboardSnapshot,
    LeaderboardPeriod>(LeaderboardController.new);
