import 'package:citygen_mobile/core/location/user_position.dart';
import 'package:citygen_mobile/features/map/domain/map_coordinate_mapper.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

abstract final class CivicReportPosition {
  static UserPosition resolve(
    CivicReport report, {
    required MapCoordinateMapper mapper,
  }) {
    if (report.usesRealCoordinates) {
      return UserPosition(
        latitude: report.latitude!,
        longitude: report.longitude!,
      );
    }

    return mapper.fromNormalized(report.lat, report.lng);
  }

  static (double lat, double lng) normalized(
    CivicReport report, {
    required MapCoordinateMapper mapper,
  }) {
    if (report.usesRealCoordinates) {
      return (
        0.5 +
            ((report.latitude! - mapper.center.latitude) /
                MapCoordinateMapper.spanDegrees),
        0.5 +
            ((report.longitude! - mapper.center.longitude) /
                MapCoordinateMapper.spanDegrees),
      );
    }

    return (report.lat, report.lng);
  }
}
