import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/location/user_position.dart';
import 'package:citygen_mobile/core/network/dio_provider.dart';
import 'package:citygen_mobile/features/map/application/location_controller.dart';
import 'package:citygen_mobile/features/sos/data/sos_repository.dart';
import 'package:citygen_mobile/features/sos/domain/sos_models.dart';

final sosRepositoryProvider = Provider<SosRepository>((ref) {
  return SosRepository(ref.watch(dioProvider));
});

class SosSnapshot {
  const SosSnapshot({
    required this.config,
    required this.events,
    this.activeEvent,
  });

  final SosConfig config;
  final List<SosEvent> events;
  final SosEvent? activeEvent;
}

class SosController extends AsyncNotifier<SosSnapshot> {
  @override
  Future<SosSnapshot> build() async {
    return _load();
  }

  Future<void> refresh() async {
    state = const AsyncLoading();
    state = await AsyncValue.guard(_load);
  }

  Future<SosSnapshot> _load() async {
    final repository = ref.read(sosRepositoryProvider);

    try {
      final results = await Future.wait([
        repository.fetchConfig(),
        repository.fetchMine(),
      ]);

      final config = results[0] as SosConfig;
      final events = results[1] as List<SosEvent>;
      SosEvent? active;
      for (final event in events) {
        if (event.isActive || event.isAcknowledged) {
          active = event;
          break;
        }
      }

      return SosSnapshot(config: config, events: events, activeEvent: active);
    } catch (_) {
      return const SosSnapshot(
        config: SosConfig.disabled,
        events: [],
      );
    }
  }

  Future<SosEvent?> sendAlert({
    required String sosType,
    String? description,
  }) async {
    final location = ref.read(locationControllerProvider);

    if (location.state != LocationAccessState.ready) {
      throw StateError('Location is required to send an SOS alert.');
    }

    final position = location.position;

    final repository = ref.read(sosRepositoryProvider);
    final event = await repository.createEvent(
      sosType: sosType,
      latitude: position.latitude,
      longitude: position.longitude,
      locationAccuracy: position.accuracyMeters,
      description: description,
    );

    await refresh();
    return event;
  }
}

final sosControllerProvider =
    AsyncNotifierProvider<SosController, SosSnapshot>(SosController.new);
