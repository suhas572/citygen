class VerificationSubmitResult {
  const VerificationSubmitResult({
    required this.confirmations,
    required this.xpAwarded,
  });

  final int confirmations;
  final int xpAwarded;
}

class ReportCreateResult {
  const ReportCreateResult({
    required this.report,
    required this.xpAwarded,
  });

  final SubmittedReport report;
  final int xpAwarded;
}

class SubmittedReport {
  const SubmittedReport({
    required this.uuid,
    required this.categorySlug,
    required this.categoryName,
    required this.iconKey,
    required this.severity,
    required this.status,
    required this.latitude,
    required this.longitude,
    this.locationAccuracy,
    this.description,
    this.createdAt,
  });

  final String uuid;
  final String categorySlug;
  final String categoryName;
  final String iconKey;
  final String severity;
  final String status;
  final double latitude;
  final double longitude;
  final double? locationAccuracy;
  final String? description;
  final DateTime? createdAt;

  factory SubmittedReport.fromJson(Map<String, dynamic> json) {
    final category = json['category'] as Map<String, dynamic>? ?? {};
    final location = json['location'] as Map<String, dynamic>? ?? {};

    return SubmittedReport(
      uuid: json['uuid'] as String,
      categorySlug: category['slug'] as String? ?? category['id'] as String,
      categoryName: category['name'] as String,
      iconKey: category['icon_key'] as String,
      severity: json['severity'] as String,
      status: json['status'] as String,
      latitude: (location['latitude'] as num).toDouble(),
      longitude: (location['longitude'] as num).toDouble(),
      locationAccuracy: (location['accuracy'] as num?)?.toDouble(),
      description: json['description'] as String?,
      createdAt: json['created_at'] != null
          ? DateTime.tryParse(json['created_at'] as String)
          : null,
    );
  }
}
