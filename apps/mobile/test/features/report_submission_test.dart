import 'package:flutter_test/flutter_test.dart';

import 'package:citygen_mobile/features/report/domain/report_submission.dart';

void main() {
  test('SubmittedReport parses API payload', () {
    final report = SubmittedReport.fromJson({
      'uuid': '550e8400-e29b-41d4-a716-446655440000',
      'category': {
        'id': 'pothole',
        'slug': 'pothole',
        'name': 'Pothole',
        'icon_key': 'pothole',
      },
      'severity': 'high',
      'status': 'reported',
      'description': 'Large hole',
      'location': {
        'latitude': 12.9716,
        'longitude': 77.5946,
        'accuracy': 8.5,
      },
      'created_at': '2026-08-10T12:00:00+00:00',
    });

    expect(report.uuid, '550e8400-e29b-41d4-a716-446655440000');
    expect(report.categorySlug, 'pothole');
    expect(report.severity, 'high');
    expect(report.latitude, 12.9716);
    expect(report.description, 'Large hole');
  });
}
