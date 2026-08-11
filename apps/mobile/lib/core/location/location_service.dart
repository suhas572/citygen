import 'package:citygen_mobile/core/location/user_position.dart';

abstract class LocationService {
  Future<bool> isServiceEnabled();

  Future<LocationAccessState> checkAccess();

  Future<LocationAccessState> requestAccess();

  Future<UserPosition> getCurrentPosition();

  Stream<UserPosition> watchPosition();

  Future<void> openAppSettings();

  Future<void> openLocationSettings();
}
