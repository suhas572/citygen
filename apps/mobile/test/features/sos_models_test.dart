import 'package:flutter_test/flutter_test.dart';

import 'package:citygen_mobile/features/sos/domain/sos_models.dart';

void main() {
  test('SosConfig parses enabled payload', () {
    final config = SosConfig.fromJson({
      'enabled': true,
      'disclaimer': 'Call official services first.',
      'emergency_numbers': [
        {'label': 'Police', 'number': '100'},
      ],
      'enabled_types': ['medical', 'fire'],
    });

    expect(config.enabled, isTrue);
    expect(config.emergencyNumbers.first.number, '100');
    expect(config.enabledTypes, ['medical', 'fire']);
  });

  test('SosEvent exposes active and acknowledged states', () {
    final active = SosEvent.fromJson({
      'uuid': 'event-1',
      'sos_type': 'medical',
      'status': 'active',
      'latitude': 12.97,
      'longitude': 77.59,
    });
    final acknowledged = SosEvent.fromJson({
      'uuid': 'event-2',
      'sos_type': 'safety',
      'status': 'acknowledged',
      'latitude': 12.97,
      'longitude': 77.59,
    });

    expect(active.isActive, isTrue);
    expect(active.typeLabel, 'Medical');
    expect(acknowledged.isAcknowledged, isTrue);
    expect(acknowledged.typeLabel, 'Safety');
  });
}
