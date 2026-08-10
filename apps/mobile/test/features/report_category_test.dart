import 'package:flutter_test/flutter_test.dart';

import 'package:citygen_mobile/core/design/tokens/cg_enums.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

void main() {
  test('ReportCategory parses API payload', () {
    final category = ReportCategory.fromJson({
      'id': 'pothole',
      'uuid': '550e8400-e29b-41d4-a716-446655440000',
      'slug': 'pothole',
      'name': 'Pothole',
      'icon_key': 'pothole',
      'sort_order': 1,
      'requires_media': true,
      'default_severity': 'high',
      'allowed_severities': ['medium', 'high', 'critical'],
      'rules': {
        'lifetime_hours': 168,
        'verification_interval_hours': 24,
        'navigation_impact': 'high',
      },
    });

    expect(category.id, 'pothole');
    expect(category.name, 'Pothole');
    expect(category.iconKey, 'pothole');
    expect(category.requiresMedia, isTrue);
    expect(category.defaultSeverity, CgSeverity.high);
  });
}
