import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/location/user_position.dart';
import 'package:citygen_mobile/core/network/dio_provider.dart';
import 'package:citygen_mobile/features/adopt/data/adopt_repository.dart';
import 'package:citygen_mobile/features/adopt/domain/adopt_models.dart';
import 'package:citygen_mobile/features/map/application/location_controller.dart';

final adoptRepositoryProvider = Provider<AdoptRepository>((ref) {
  return AdoptRepository(ref.watch(dioProvider));
});

class AdoptSnapshot {
  const AdoptSnapshot({
    required this.availableAreas,
    required this.memberships,
    required this.enabled,
  });

  final List<AdoptArea> availableAreas;
  final List<AdoptMembership> memberships;
  final bool enabled;

  static const disabled = AdoptSnapshot(
    availableAreas: [],
    memberships: [],
    enabled: false,
  );
}

class AdoptController extends AsyncNotifier<AdoptSnapshot> {
  @override
  Future<AdoptSnapshot> build() async {
    return _load();
  }

  Future<void> refresh() async {
    state = const AsyncLoading();
    state = await AsyncValue.guard(_load);
  }

  Future<AdoptSnapshot> _load() async {
    final repository = ref.read(adoptRepositoryProvider);

    try {
      final results = await Future.wait([
        repository.fetchAvailableAreas(),
        repository.fetchMine(),
      ]);

      return AdoptSnapshot(
        availableAreas: results[0] as List<AdoptArea>,
        memberships: results[1] as List<AdoptMembership>,
        enabled: true,
      );
    } catch (_) {
      return AdoptSnapshot.disabled;
    }
  }

  Future<void> adopt(String areaUuid) async {
    final repository = ref.read(adoptRepositoryProvider);
    await repository.adoptArea(areaUuid);
    await refresh();
  }

  Future<void> checkIn(String membershipUuid) async {
    final location = ref.read(locationControllerProvider);

    if (location.state != LocationAccessState.ready) {
      throw StateError('Location is required to check in.');
    }

    final position = location.position;
    final repository = ref.read(adoptRepositoryProvider);

    await repository.checkIn(
      membershipUuid: membershipUuid,
      latitude: position.latitude,
      longitude: position.longitude,
    );
    await refresh();
  }

  Future<void> abandon(String membershipUuid) async {
    final repository = ref.read(adoptRepositoryProvider);
    await repository.abandon(membershipUuid);
    await refresh();
  }
}

final adoptControllerProvider =
    AsyncNotifierProvider<AdoptController, AdoptSnapshot>(AdoptController.new);
