class HazardAhead {
  const HazardAhead({
    required this.reportUuid,
    required this.severity,
    required this.distanceAheadMeters,
    this.categorySlug,
  });

  final String reportUuid;
  final String severity;
  final int distanceAheadMeters;
  final String? categorySlug;

  factory HazardAhead.fromJson(Map<String, dynamic> json) {
    return HazardAhead(
      reportUuid: json['report_uuid'] as String,
      severity: json['severity'] as String,
      distanceAheadMeters: json['distance_ahead_meters'] as int,
      categorySlug: json['category_slug'] as String?,
    );
  }
}
