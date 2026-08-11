import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/network/dio_provider.dart';
import 'package:citygen_mobile/features/rewards/data/rewards_repository.dart';
import 'package:citygen_mobile/features/rewards/domain/rewards_models.dart';

final rewardsRepositoryProvider = Provider<RewardsRepository>((ref) {
  return RewardsRepository(ref.watch(dioProvider));
});

class RewardsSnapshot {
  const RewardsSnapshot({
    required this.challenges,
    required this.coinBalance,
  });

  final List<WeeklyChallenge> challenges;
  final int coinBalance;
}

class RewardsController extends AsyncNotifier<RewardsSnapshot> {
  @override
  Future<RewardsSnapshot> build() async {
    return _load();
  }

  Future<void> refresh() async {
    state = const AsyncLoading();
    state = await AsyncValue.guard(_load);
  }

  Future<RewardsSnapshot> _load() async {
    final repository = ref.read(rewardsRepositoryProvider);

    try {
      final results = await Future.wait([
        repository.fetchActiveChallenges(),
        repository.fetchCoinBalance(),
      ]);

      return RewardsSnapshot(
        challenges: results[0] as List<WeeklyChallenge>,
        coinBalance: (results[1] as CivicCoinBalance).balance,
      );
    } catch (_) {
      return const RewardsSnapshot(
        challenges: [
          WeeklyChallenge(
            slug: 'weekly-reporter',
            title: 'Weekly Reporter',
            description: 'Submit 3 hazard reports this week.',
            target: 3,
            progress: 1,
            coinReward: 15,
            completed: false,
          ),
          WeeklyChallenge(
            slug: 'weekly-verifier',
            title: 'Watchful Week',
            description: 'Verify 5 nearby reports this week.',
            target: 5,
            progress: 2,
            coinReward: 20,
            completed: false,
          ),
        ],
        coinBalance: 24,
      );
    }
  }
}

final rewardsControllerProvider =
    AsyncNotifierProvider<RewardsController, RewardsSnapshot>(
      RewardsController.new,
    );
