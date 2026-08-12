import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/network/dio_provider.dart';
import 'package:citygen_mobile/features/polls/data/poll_repository.dart';
import 'package:citygen_mobile/features/polls/domain/poll_models.dart';

final pollRepositoryProvider = Provider<PollRepository>((ref) {
  return PollRepository(ref.watch(dioProvider));
});

class PollsSnapshot {
  const PollsSnapshot({
    required this.polls,
    required this.enabled,
  });

  final List<CivicPoll> polls;
  final bool enabled;

  static const disabled = PollsSnapshot(polls: [], enabled: false);
}

class PollsController extends AsyncNotifier<PollsSnapshot> {
  @override
  Future<PollsSnapshot> build() async {
    return _load();
  }

  Future<void> refresh() async {
    state = const AsyncLoading();
    state = await AsyncValue.guard(_load);
  }

  Future<PollsSnapshot> _load() async {
    final repository = ref.read(pollRepositoryProvider);

    try {
      final polls = await repository.fetchActivePolls();

      return PollsSnapshot(polls: polls, enabled: true);
    } catch (_) {
      return PollsSnapshot.disabled;
    }
  }

  Future<CivicPoll> vote({
    required String pollUuid,
    required String optionUuid,
  }) async {
    final repository = ref.read(pollRepositoryProvider);
    final updated = await repository.vote(
      pollUuid: pollUuid,
      optionUuid: optionUuid,
    );
    await refresh();

    return updated;
  }
}

final pollsControllerProvider =
    AsyncNotifierProvider<PollsController, PollsSnapshot>(PollsController.new);
