import 'package:flutter_test/flutter_test.dart';

import 'package:citygen_mobile/core/location/user_position.dart';
import 'package:citygen_mobile/features/map/domain/map_coordinate_mapper.dart';

void main() {
  test('MapCoordinateMapper converts normalized points around center', () {
    const center = UserPosition(latitude: 10, longitude: 20);
    const mapper = MapCoordinateMapper(center: center);

    final point = mapper.fromNormalized(0.5, 0.5);

    expect(point.latitude, closeTo(10, 0.0001));
    expect(point.longitude, closeTo(20, 0.0001));
  });

  test('MapCoordinateMapper offsets normalized coordinates', () {
    const center = UserPosition(latitude: 0, longitude: 0);
    const mapper = MapCoordinateMapper(center: center);

    final point = mapper.fromNormalized(1, 1);

    expect(point.latitude, greaterThan(0));
    expect(point.longitude, greaterThan(0));
  });
}
