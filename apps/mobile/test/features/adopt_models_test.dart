import 'package:flutter_test/flutter_test.dart';

import 'package:citygen_mobile/features/adopt/domain/adopt_models.dart';

void main() {
  test('AdoptArea parses capacity from active adopters', () {
    final area = AdoptArea.fromJson({
      'uuid': 'area-1',
      'name': 'Market Street Block',
      'center_latitude': 37.78,
      'center_longitude': -122.41,
      'radius_meters': 400,
      'max_adopters': 5,
      'active_adopters': 3,
      'is_active': true,
    });

    expect(area.hasCapacity, isTrue);
    expect(area.name, 'Market Street Block');
  });

  test('AdoptMembership parses nested area payload', () {
    final membership = AdoptMembership.fromJson({
      'uuid': 'membership-1',
      'status': 'active',
      'adopted_at': '2026-08-12T10:00:00Z',
      'area': {
        'uuid': 'area-1',
        'name': 'Oak Avenue',
        'center_latitude': 37.77,
        'center_longitude': -122.42,
        'radius_meters': 300,
        'max_adopters': 8,
        'is_active': true,
      },
    });

    expect(membership.isActive, isTrue);
    expect(membership.area?.name, 'Oak Avenue');
  });
}
