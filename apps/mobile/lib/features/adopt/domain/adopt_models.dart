class AdoptArea {
  const AdoptArea({
    required this.uuid,
    required this.name,
    this.description,
    required this.centerLatitude,
    required this.centerLongitude,
    required this.radiusMeters,
    required this.maxAdopters,
    this.activeAdopters,
    required this.isActive,
  });

  final String uuid;
  final String name;
  final String? description;
  final double centerLatitude;
  final double centerLongitude;
  final int radiusMeters;
  final int maxAdopters;
  final int? activeAdopters;
  final bool isActive;

  bool get hasCapacity =>
      activeAdopters == null || activeAdopters! < maxAdopters;

  factory AdoptArea.fromJson(Map<String, dynamic> json) {
    return AdoptArea(
      uuid: json['uuid'] as String? ?? '',
      name: json['name'] as String? ?? '',
      description: json['description'] as String?,
      centerLatitude: (json['center_latitude'] as num?)?.toDouble() ?? 0,
      centerLongitude: (json['center_longitude'] as num?)?.toDouble() ?? 0,
      radiusMeters: (json['radius_meters'] as num?)?.toInt() ?? 0,
      maxAdopters: (json['max_adopters'] as num?)?.toInt() ?? 0,
      activeAdopters: (json['active_adopters'] as num?)?.toInt(),
      isActive: json['is_active'] as bool? ?? false,
    );
  }
}

class AdoptMembership {
  const AdoptMembership({
    required this.uuid,
    required this.status,
    this.adoptedAt,
    this.lastCheckInAt,
    this.area,
  });

  final String uuid;
  final String status;
  final String? adoptedAt;
  final String? lastCheckInAt;
  final AdoptArea? area;

  bool get isActive => status == 'active';

  factory AdoptMembership.fromJson(Map<String, dynamic> json) {
    final areaJson = json['area'] as Map<String, dynamic>?;

    return AdoptMembership(
      uuid: json['uuid'] as String? ?? '',
      status: json['status'] as String? ?? 'active',
      adoptedAt: json['adopted_at'] as String?,
      lastCheckInAt: json['last_check_in_at'] as String?,
      area: areaJson != null ? AdoptArea.fromJson(areaJson) : null,
    );
  }
}
