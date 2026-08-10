import 'package:flutter_test/flutter_test.dart';

import 'package:citygen_mobile/core/location/user_position.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

void main() {
  test('RouteCandidate parses API payload', () {
    final route = RouteCandidate.fromJson({
      'id': 'fastest',
      'label': 'Fastest',
      'duration_minutes': 20,
      'distance_km': 8.4,
      'hazard_count': 3,
      'is_safer': false,
      'polyline': [
        {'latitude': 12.9716, 'longitude': 77.5946},
        {'latitude': 12.9750, 'longitude': 77.6063},
      ],
    });

    expect(route.id, 'fastest');
    expect(route.geoPolyline, hasLength(2));
    expect(
      route.displayPolyline(const UserPosition(latitude: 12.9716, longitude: 77.5946)),
      isNotEmpty,
    );
  });
}
