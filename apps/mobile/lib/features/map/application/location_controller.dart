import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/location/geolocator_location_service.dart';
import 'package:citygen_mobile/core/location/location_service.dart';
import 'package:citygen_mobile/core/location/user_position.dart';

final locationServiceProvider = Provider<LocationService>(
  (ref) => GeolocatorLocationService(),
);

class LocationController extends StateNotifier<LocationSnapshot> {
  LocationController(this._service) : super(const LocationSnapshot());

  final LocationService _service;

  Future<void> initialize() async {
    await refresh(access: await _service.checkAccess());
  }

  Future<void> requestPermission() async {
    state = state.copyWith(state: LocationAccessState.locating);
    final access = await _service.requestAccess();
    await refresh(access: access);
  }

  Future<void> refresh({LocationAccessState? access}) async {
    final resolvedAccess = access ?? await _service.checkAccess();
    if (resolvedAccess != LocationAccessState.ready) {
      state = LocationSnapshot(
        state: resolvedAccess,
        position: state.position,
      );
      return;
    }

    state = state.copyWith(state: LocationAccessState.locating);

    try {
      final position = await _service.getCurrentPosition();
      state = LocationSnapshot(
        state: LocationAccessState.ready,
        position: position,
      );
    } catch (error) {
      state = LocationSnapshot(
        state: LocationAccessState.error,
        position: state.position,
        message: 'Could not determine your location.',
      );
    }
  }

  Future<void> openSettings() async {
    final access = state.state;
    if (access == LocationAccessState.serviceDisabled) {
      await _service.openLocationSettings();
    } else {
      await _service.openAppSettings();
    }
    await refresh();
  }
}

final locationControllerProvider =
    StateNotifierProvider<LocationController, LocationSnapshot>((ref) {
      return LocationController(ref.watch(locationServiceProvider));
    });

final locationBootstrapProvider = FutureProvider<void>((ref) async {
  await ref.read(locationControllerProvider.notifier).initialize();
});
