import 'package:flutter_test/flutter_test.dart';

import 'package:citygen_mobile/core/location/user_position.dart';
import 'package:citygen_mobile/features/map/data/map_reports_repository.dart';

void main() {
  test('MapReportMapper parses nearby report payloads', () {
    final report = MapReportMapper.fromApiJson(
      {
        'uuid': 'report-uuid',
        'category': {
          'slug': 'pothole',
          'name': 'Pothole',
          'icon_key': 'pothole',
        },
        'severity': 'high',
        'status': 'reported',
        'description': 'Large pothole',
        'location': {
          'latitude': 12.9716,
          'longitude': 77.5946,
        },
        'distance_meters': 120,
        'created_at': '2026-08-10T12:00:00Z',
      },
      center: const UserPosition(latitude: 12.97, longitude: 77.59),
    );

    expect(report.id, 'report-uuid');
    expect(report.categoryId, 'pothole');
    expect(report.latitude, 12.9716);
    expect(report.longitude, 77.5946);
    expect(report.distanceMeters, 120);
    expect(report.usesRealCoordinates, isTrue);
  });
}
