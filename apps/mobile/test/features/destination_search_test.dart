import 'package:flutter_test/flutter_test.dart';

import 'package:citygen_mobile/shared/mock/models.dart';

void main() {
  test('PlaceSuggestion parses API payload', () {
    final place = PlaceSuggestion.fromJson({
      'id': 'city-hospital',
      'name': 'City Hospital',
      'subtitle': 'MG Road, Bengaluru',
      'latitude': 12.975,
      'longitude': 77.6063,
    });

    expect(place.id, 'city-hospital');
    expect(place.name, 'City Hospital');
    expect(place.lat, 12.975);
    expect(place.lng, 77.6063);
  });
}
