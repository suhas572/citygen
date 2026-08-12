class SosEmergencyNumber {
  const SosEmergencyNumber({required this.label, required this.number});

  final String label;
  final String number;

  factory SosEmergencyNumber.fromJson(Map<String, dynamic> json) {
    return SosEmergencyNumber(
      label: json['label'] as String? ?? '',
      number: json['number'] as String? ?? '',
    );
  }
}

class SosConfig {
  const SosConfig({
    required this.enabled,
    this.disclaimer,
    this.emergencyNumbers = const [],
    this.enabledTypes = const [],
  });

  final bool enabled;
  final String? disclaimer;
  final List<SosEmergencyNumber> emergencyNumbers;
  final List<String> enabledTypes;

  factory SosConfig.fromJson(Map<String, dynamic> json) {
    final numbers = (json['emergency_numbers'] as List<dynamic>? ?? [])
        .cast<Map<String, dynamic>>();

    return SosConfig(
      enabled: json['enabled'] as bool? ?? false,
      disclaimer: json['disclaimer'] as String?,
      emergencyNumbers: numbers
          .map(SosEmergencyNumber.fromJson)
          .toList(growable: false),
      enabledTypes: (json['enabled_types'] as List<dynamic>? ?? [])
          .map((item) => item as String)
          .toList(growable: false),
    );
  }

  static const disabled = SosConfig(enabled: false);
}

class SosEvent {
  const SosEvent({
    required this.uuid,
    required this.sosType,
    required this.status,
    required this.latitude,
    required this.longitude,
    this.description,
    this.createdAt,
    this.acknowledgedAt,
    this.closedAt,
  });

  final String uuid;
  final String sosType;
  final String status;
  final double latitude;
  final double longitude;
  final String? description;
  final String? createdAt;
  final String? acknowledgedAt;
  final String? closedAt;

  bool get isActive => status == 'active';
  bool get isAcknowledged => status == 'acknowledged';

  factory SosEvent.fromJson(Map<String, dynamic> json) {
    return SosEvent(
      uuid: json['uuid'] as String? ?? '',
      sosType: json['sos_type'] as String? ?? 'other',
      status: json['status'] as String? ?? 'active',
      latitude: (json['latitude'] as num?)?.toDouble() ?? 0,
      longitude: (json['longitude'] as num?)?.toDouble() ?? 0,
      description: json['description'] as String?,
      createdAt: json['created_at'] as String?,
      acknowledgedAt: json['acknowledged_at'] as String?,
      closedAt: json['closed_at'] as String?,
    );
  }

  String get typeLabel {
    switch (sosType) {
      case 'medical':
        return 'Medical';
      case 'safety':
        return 'Safety';
      case 'fire':
        return 'Fire';
      default:
        return 'Other';
    }
  }
}
