import 'package:citygen_mobile/core/design/tokens/cg_enums.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

class ReportMediaDetail {
  const ReportMediaDetail({
    required this.uuid,
    required this.mediaType,
    this.url,
    this.width,
    this.height,
  });

  final String uuid;
  final String mediaType;
  final String? url;
  final int? width;
  final int? height;

  bool get isPhoto => mediaType == 'photo';

  factory ReportMediaDetail.fromJson(Map<String, dynamic> json) {
    return ReportMediaDetail(
      uuid: json['uuid'] as String,
      mediaType: json['media_type'] as String? ?? 'photo',
      url: json['url'] as String?,
      width: json['width'] as int?,
      height: json['height'] as int?,
    );
  }
}

class ReportDetail {
  const ReportDetail({
    required this.uuid,
    required this.categoryId,
    required this.categoryName,
    required this.iconKey,
    required this.severity,
    required this.status,
    required this.citizenStatusLabel,
    required this.latitude,
    required this.longitude,
    required this.reportedAt,
    required this.reporterDisplayName,
    this.description,
    this.distanceMeters,
    this.media = const [],
    this.confirmations = 0,
    this.verification = CgVerificationState.unverified,
    this.comments = const [],
  });

  final String uuid;
  final String categoryId;
  final String categoryName;
  final String iconKey;
  final CgSeverity severity;
  final String status;
  final String citizenStatusLabel;
  final double latitude;
  final double longitude;
  final DateTime reportedAt;
  final String reporterDisplayName;
  final String? description;
  final int? distanceMeters;
  final List<ReportMediaDetail> media;
  final int confirmations;
  final CgVerificationState verification;
  final List<ReportComment> comments;

  ReportMediaDetail? get primaryPhoto {
    for (final item in media) {
      if (item.isPhoto && item.url != null) return item;
    }
    return null;
  }

  String get timeAgoLabel {
    final minutes = DateTime.now().difference(reportedAt).inMinutes;
    if (minutes < 1) return 'just now';
    if (minutes < 60) return '$minutes min ago';
    final hours = minutes ~/ 60;
    if (hours < 24) return '$hours h ago';
    return '${hours ~/ 24} d ago';
  }

  String get distanceLabel {
    final meters = distanceMeters;
    if (meters == null) return 'Nearby';
    if (meters < 1000) return '$meters m away';
    return '${(meters / 1000).toStringAsFixed(1)} km away';
  }

  ReportDetail copyWith({
    List<ReportComment>? comments,
  }) {
    return ReportDetail(
      uuid: uuid,
      categoryId: categoryId,
      categoryName: categoryName,
      iconKey: iconKey,
      severity: severity,
      status: status,
      citizenStatusLabel: citizenStatusLabel,
      latitude: latitude,
      longitude: longitude,
      reportedAt: reportedAt,
      reporterDisplayName: reporterDisplayName,
      description: description,
      distanceMeters: distanceMeters,
      media: media,
      confirmations: confirmations,
      verification: verification,
      comments: comments ?? this.comments,
    );
  }

  factory ReportDetail.fromJson(Map<String, dynamic> json) {
    final category = json['category'] as Map<String, dynamic>? ?? {};
    final location = json['location'] as Map<String, dynamic>? ?? {};
    final reporter = json['reporter'] as Map<String, dynamic>? ?? {};
    final media = (json['media'] as List<dynamic>? ?? [])
        .cast<Map<String, dynamic>>();

    return ReportDetail(
      uuid: json['uuid'] as String,
      categoryId: category['slug'] as String? ?? category['id'] as String,
      categoryName: category['name'] as String? ?? 'Report',
      iconKey: category['icon_key'] as String? ?? 'other',
      severity: _severityFromApi(json['severity'] as String?),
      status: json['status'] as String? ?? 'reported',
      citizenStatusLabel:
          json['citizen_status_label'] as String? ?? 'Reported',
      latitude: (location['latitude'] as num).toDouble(),
      longitude: (location['longitude'] as num).toDouble(),
      description: json['description'] as String?,
      reportedAt: DateTime.tryParse(json['created_at'] as String? ?? '') ??
          DateTime.now(),
      reporterDisplayName:
          reporter['display_name'] as String? ?? 'Citizen',
      distanceMeters: null,
      confirmations: json['confirmations'] as int? ?? 0,
      media: media.map(ReportMediaDetail.fromJson).toList(growable: false),
      comments: (json['comments'] as List<dynamic>? ?? [])
          .cast<Map<String, dynamic>>()
          .map(ReportComment.fromJson)
          .toList(growable: false),
    );
  }

  factory ReportDetail.fromCivicReport(CivicReport report) {
    return ReportDetail(
      uuid: report.id,
      categoryId: report.categoryId,
      categoryName: report.categoryName,
      iconKey: report.iconKey,
      severity: report.severity,
      status: report.status.name,
      citizenStatusLabel: _statusLabelFromMarker(report.status),
      latitude: report.latitude ?? report.lat,
      longitude: report.longitude ?? report.lng,
      description: report.description,
      reportedAt: report.reportedAt,
      reporterDisplayName: report.reporterName,
      distanceMeters: report.distanceMeters,
      confirmations: report.confirmations,
      verification: report.verification,
      comments: report.comments,
    );
  }

  static CgSeverity _severityFromApi(String? value) {
    return switch (value) {
      'low' => CgSeverity.low,
      'high' => CgSeverity.high,
      'critical' => CgSeverity.critical,
      _ => CgSeverity.medium,
    };
  }

  static String _statusLabelFromMarker(CgReportMarkerStatus status) {
    return switch (status) {
      CgReportMarkerStatus.confirmed => 'Community verified',
      CgReportMarkerStatus.needsVerification => 'Needs verification',
      CgReportMarkerStatus.resolved => 'Resolved',
      CgReportMarkerStatus.active => 'Reported',
    };
  }
}
