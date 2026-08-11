import 'package:citygen_mobile/core/location/location_service.dart';
import 'package:citygen_mobile/core/location/user_position.dart';

class FakeLocationService implements LocationService {
  LocationAccessState access = LocationAccessState.ready;
  UserPosition position = UserPosition.fallback;

  @override
  Future<LocationAccessState> checkAccess() async => access;

  @override
  Future<UserPosition> getCurrentPosition() async => position;

  @override
  Stream<UserPosition> watchPosition() async* {
    yield position;
  }

  @override
  Future<bool> isServiceEnabled() async =>
      access != LocationAccessState.serviceDisabled;

  @override
  Future<void> openAppSettings() async {}

  @override
  Future<void> openLocationSettings() async {}

  @override
  Future<LocationAccessState> requestAccess() async => access;
}
