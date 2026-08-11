import 'package:flutter_test/flutter_test.dart';

import 'package:citygen_mobile/core/location/user_position.dart';
import 'package:citygen_mobile/features/navigation/domain/navigation_progress.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

void main() {
  test('NavigationProgressCalculator estimates remaining distance', () {
    const calculator = NavigationProgressCalculator();
    const destination = PlaceSuggestion(
      id: 'city-hospital',
      name: 'City Hospital',
      subtitle: 'MG Road',
      lat: 12.975,
      lng: 77.6063,
    );
    const route = RouteCandidate(
      id: 'fastest',
      label: 'Fastest',
      durationMinutes: 20,
      distanceKm: 8.0,
      hazardCount: 2,
      isSafer: false,
      polyline: [],
      geoPolyline: [
        GeoPoint(latitude: 12.9716, longitude: 77.5946),
        GeoPoint(latitude: 12.975, longitude: 77.6063),
      ],
    );

    final progress = calculator.compute(
      position: const UserPosition(latitude: 12.9716, longitude: 77.5946),
      destination: destination,
      route: route,
    );

    expect(progress.instruction, contains('City Hospital'));
    expect(progress.remainingMeters, greaterThan(0));
    expect(progress.etaMinutes, greaterThan(0));
  });
}
