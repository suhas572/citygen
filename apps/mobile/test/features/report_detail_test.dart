import 'package:flutter_test/flutter_test.dart';

import 'package:citygen_mobile/features/report/domain/report_detail.dart';

void main() {
  test('ReportDetail parses API payload with media and reporter', () {
    final detail = ReportDetail.fromJson({
      'uuid': 'report-uuid',
      'category': {
        'slug': 'pothole',
        'name': 'Pothole',
        'icon_key': 'pothole',
      },
      'severity': 'high',
      'status': 'community_verified',
      'citizen_status_label': 'Community verified',
      'description': 'Large pothole near the curb.',
      'location': {
        'latitude': 12.9716,
        'longitude': 77.5946,
      },
      'reporter': {
        'display_name': 'Asha K.',
      },
      'created_at': '2026-08-10T12:00:00Z',
      'media': [
        {
          'uuid': 'media-uuid',
          'media_type': 'photo',
          'url': 'http://127.0.0.1:8000/api/v1/reports/report-uuid/media/media-uuid',
          'width': 640,
          'height': 480,
        },
      ],
    });

    expect(detail.uuid, 'report-uuid');
    expect(detail.citizenStatusLabel, 'Community verified');
    expect(detail.reporterDisplayName, 'Asha K.');
    expect(detail.primaryPhoto?.url, isNotNull);
  });
}
