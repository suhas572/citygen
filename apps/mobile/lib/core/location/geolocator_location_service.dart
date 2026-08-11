import 'package:geolocator/geolocator.dart';

import 'package:citygen_mobile/core/location/location_service.dart';
import 'package:citygen_mobile/core/location/user_position.dart';

class GeolocatorLocationService implements LocationService {
  @override
  Future<bool> isServiceEnabled() => Geolocator.isLocationServiceEnabled();

  @override
  Future<LocationAccessState> checkAccess() async {
    if (!await isServiceEnabled()) {
      return LocationAccessState.serviceDisabled;
    }

    return _mapPermission(await Geolocator.checkPermission());
  }

  @override
  Future<LocationAccessState> requestAccess() async {
    if (!await isServiceEnabled()) {
      return LocationAccessState.serviceDisabled;
    }

    var permission = await Geolocator.checkPermission();
    if (permission == LocationPermission.denied) {
      permission = await Geolocator.requestPermission();
    }

    return _mapPermission(permission);
  }

  @override
  Future<UserPosition> getCurrentPosition() async {
    final position = await Geolocator.getCurrentPosition(
      locationSettings: const LocationSettings(
        accuracy: LocationAccuracy.high,
      ),
    );

    return UserPosition(
      latitude: position.latitude,
      longitude: position.longitude,
      accuracyMeters: position.accuracy,
    );
  }

  @override
  Stream<UserPosition> watchPosition() {
    return Geolocator.getPositionStream(
      locationSettings: const LocationSettings(
        accuracy: LocationAccuracy.high,
        distanceFilter: 5,
      ),
    ).map(
      (position) => UserPosition(
        latitude: position.latitude,
        longitude: position.longitude,
        accuracyMeters: position.accuracy,
      ),
    );
  }

  @override
  Future<void> openAppSettings() => Geolocator.openAppSettings();

  @override
  Future<void> openLocationSettings() => Geolocator.openLocationSettings();

  LocationAccessState _mapPermission(LocationPermission permission) {
    return switch (permission) {
      LocationPermission.always ||
      LocationPermission.whileInUse => LocationAccessState.ready,
      LocationPermission.denied => LocationAccessState.permissionDenied,
      LocationPermission.deniedForever =>
        LocationAccessState.permissionDeniedForever,
      LocationPermission.unableToDetermine => LocationAccessState.unknown,
    };
  }
}
