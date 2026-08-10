import 'dart:math' as math;

import 'package:citygen_mobile/shared/mock/models.dart';

class MapReportCluster {
  const MapReportCluster({
    required this.reports,
    required this.latitude,
    required this.longitude,
  });

  final List<CivicReport> reports;
  final double latitude;
  final double longitude;

  bool get isCluster => reports.length > 1;
  int get count => reports.length;
  CivicReport get primary => reports.first;
}

abstract final class MapReportClusterer {
  static const double clusterRadiusMeters = 75;

  static List<MapReportCluster> cluster(List<CivicReport> reports) {
    if (reports.length <= 1) {
      return [
        for (final report in reports)
          MapReportCluster(
            reports: [report],
            latitude: _latitude(report),
            longitude: _longitude(report),
          ),
      ];
    }

    final remaining = List<CivicReport>.from(reports);
    final clusters = <MapReportCluster>[];

    while (remaining.isNotEmpty) {
      final seed = remaining.removeAt(0);
      final group = <CivicReport>[seed];

      remaining.removeWhere((report) {
        final withinRadius = _distanceMeters(
              _latitude(seed),
              _longitude(seed),
              _latitude(report),
              _longitude(report),
            ) <=
            clusterRadiusMeters;
        if (withinRadius) {
          group.add(report);
        }
        return withinRadius;
      });

      final latitude =
          group.map(_latitude).reduce((a, b) => a + b) / group.length;
      final longitude =
          group.map(_longitude).reduce((a, b) => a + b) / group.length;

      clusters.add(
        MapReportCluster(
          reports: group,
          latitude: latitude,
          longitude: longitude,
        ),
      );
    }

    return clusters;
  }

  static double _latitude(CivicReport report) =>
      report.latitude ?? report.lat;

  static double _longitude(CivicReport report) =>
      report.longitude ?? report.lng;

  static double _distanceMeters(
    double lat1,
    double lng1,
    double lat2,
    double lng2,
  ) {
    const earthRadius = 6371000.0;
    final latFrom = _toRadians(lat1);
    final latTo = _toRadians(lat2);
    final latDelta = _toRadians(lat2 - lat1);
    final lngDelta = _toRadians(lng2 - lng1);

    final a = math.sin(latDelta / 2) * math.sin(latDelta / 2) +
        math.cos(latFrom) *
            math.cos(latTo) *
            math.sin(lngDelta / 2) *
            math.sin(lngDelta / 2);
    final c = 2 * math.atan2(math.sqrt(a), math.sqrt(1 - a));

    return earthRadius * c;
  }

  static double _toRadians(double degrees) => degrees * (math.pi / 180);
}
