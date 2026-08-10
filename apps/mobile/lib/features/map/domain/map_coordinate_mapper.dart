import 'package:citygen_mobile/core/location/user_position.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

/// Converts prototype normalized map coordinates into lat/lng near a center point.
class MapCoordinateMapper {
  const MapCoordinateMapper({required this.center});

  final UserPosition center;

  /// Roughly ~2km span for the mock city viewport.
  static const double spanDegrees = 0.02;

  UserPosition fromNormalized(double lat, double lng) {
    return UserPosition(
      latitude: center.latitude + ((lat - 0.5) * spanDegrees),
      longitude: center.longitude + ((lng - 0.5) * spanDegrees),
    );
  }

  OffsetPoint toNormalized(double latitude, double longitude) {
    return OffsetPoint(
      0.5 + ((latitude - center.latitude) / spanDegrees),
      0.5 + ((longitude - center.longitude) / spanDegrees),
    );
  }
}
