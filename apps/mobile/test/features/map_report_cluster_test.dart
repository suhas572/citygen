import 'package:flutter_test/flutter_test.dart';

import 'package:citygen_mobile/features/map/domain/map_report_cluster.dart';
import 'package:citygen_mobile/shared/mock/models.dart';
import 'package:citygen_mobile/core/design/tokens/cg_enums.dart';

void main() {
  test('MapReportClusterer groups nearby reports', () {
    final reports = [
      CivicReport(
        id: 'a',
        categoryId: 'pothole',
        categoryName: 'Pothole',
        iconKey: 'pothole',
        severity: CgSeverity.high,
        lat: 0.5,
        lng: 0.5,
        latitude: 12.9716,
        longitude: 77.5946,
        reportedAt: DateTime.now(),
        confirmations: 0,
        distanceMeters: 10,
      ),
      CivicReport(
        id: 'b',
        categoryId: 'garbage',
        categoryName: 'Garbage',
        iconKey: 'garbage',
        severity: CgSeverity.low,
        lat: 0.5,
        lng: 0.5,
        latitude: 12.97161,
        longitude: 77.59461,
        reportedAt: DateTime.now(),
        confirmations: 0,
        distanceMeters: 12,
      ),
      CivicReport(
        id: 'c',
        categoryId: 'flood',
        categoryName: 'Flooding',
        iconKey: 'flood',
        severity: CgSeverity.critical,
        lat: 0.6,
        lng: 0.6,
        latitude: 13.0,
        longitude: 78.0,
        reportedAt: DateTime.now(),
        confirmations: 0,
        distanceMeters: 5000,
      ),
    ];

    final clusters = MapReportClusterer.cluster(reports);

    expect(clusters.length, 2);
    expect(clusters.first.count, 2);
    expect(clusters.last.count, 1);
  });
}
