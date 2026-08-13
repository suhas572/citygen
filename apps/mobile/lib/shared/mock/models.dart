import 'package:citygen_mobile/core/design/tokens/cg_enums.dart';
import 'package:citygen_mobile/core/location/user_position.dart';
import 'package:citygen_mobile/features/map/domain/map_coordinate_mapper.dart';

/// Backend-shaped category — Flutter must not hardcode the catalog.
class ReportCategory {
  const ReportCategory({
    required this.id,
    required this.name,
    required this.iconKey,
    required this.sortOrder,
    this.requiresMedia = false,
    this.defaultSeverity = CgSeverity.medium,
  });

  final String id;
  final String name;
  final String iconKey;
  final int sortOrder;
  final bool requiresMedia;
  final CgSeverity defaultSeverity;

  factory ReportCategory.fromJson(Map<String, dynamic> json) {
    return ReportCategory(
      id: json['id'] as String,
      name: json['name'] as String,
      iconKey: json['icon_key'] as String,
      sortOrder: json['sort_order'] as int,
      requiresMedia: json['requires_media'] as bool? ?? false,
      defaultSeverity: _severityFromApi(json['default_severity'] as String?),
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
}

class CivicReport {
  const CivicReport({
    required this.id,
    required this.categoryId,
    required this.categoryName,
    required this.iconKey,
    required this.severity,
    required this.lat,
    required this.lng,
    required this.reportedAt,
    required this.confirmations,
    required this.distanceMeters,
    this.latitude,
    this.longitude,
    this.description,
    this.status = CgReportMarkerStatus.active,
    this.verification = CgVerificationState.unverified,
    this.reporterName = 'Citizen',
    this.reporterTrust = CgTrustTier.reliable,
    this.comments = const [],
  });

  final String id;
  final String categoryId;
  final String categoryName;
  final String iconKey;
  final CgSeverity severity;
  final double lat;
  final double lng;
  final double? latitude;
  final double? longitude;
  final DateTime reportedAt;
  final int confirmations;
  final int distanceMeters;
  final String? description;
  final CgReportMarkerStatus status;
  final CgVerificationState verification;
  final String reporterName;
  final CgTrustTier reporterTrust;
  final List<ReportComment> comments;

  String get timeAgoLabel {
    final minutes = DateTime.now().difference(reportedAt).inMinutes;
    if (minutes < 1) return 'just now';
    if (minutes < 60) return '$minutes min ago';
    final hours = minutes ~/ 60;
    if (hours < 24) return '$hours h ago';
    return '${hours ~/ 24} d ago';
  }

  String get distanceLabel {
    if (distanceMeters < 1000) return '$distanceMeters m away';
    return '${(distanceMeters / 1000).toStringAsFixed(1)} km away';
  }

  bool get usesRealCoordinates => latitude != null && longitude != null;

  CivicReport copyWith({
    int? confirmations,
    CgVerificationState? verification,
    CgReportMarkerStatus? status,
    List<ReportComment>? comments,
  }) {
    return CivicReport(
      id: id,
      categoryId: categoryId,
      categoryName: categoryName,
      iconKey: iconKey,
      severity: severity,
      lat: lat,
      lng: lng,
      latitude: latitude,
      longitude: longitude,
      reportedAt: reportedAt,
      confirmations: confirmations ?? this.confirmations,
      distanceMeters: distanceMeters,
      description: description,
      status: status ?? this.status,
      verification: verification ?? this.verification,
      reporterName: reporterName,
      reporterTrust: reporterTrust,
      comments: comments ?? this.comments,
    );
  }
}

class ReportComment {
  const ReportComment({
    required this.id,
    required this.author,
    required this.body,
    required this.createdAt,
    this.authorId,
    this.isOfficial = false,
  });

  final String id;
  final String author;
  final String body;
  final DateTime createdAt;
  final String? authorId;
  final bool isOfficial;

  factory ReportComment.fromJson(Map<String, dynamic> json) {
    final author = json['author'] as Map<String, dynamic>? ?? {};

    return ReportComment(
      id: json['uuid'] as String,
      author: author['display_name'] as String? ?? 'Citizen',
      body: json['body'] as String,
      createdAt: DateTime.tryParse(json['created_at'] as String? ?? '') ??
          DateTime.now(),
      authorId: author['uuid'] as String?,
      isOfficial: json['is_official'] as bool? ?? false,
    );
  }
}

class PlaceSuggestion {
  const PlaceSuggestion({
    required this.id,
    required this.name,
    required this.subtitle,
    required this.lat,
    required this.lng,
  });

  final String id;
  final String name;
  final String subtitle;
  final double lat;
  final double lng;

  factory PlaceSuggestion.fromJson(Map<String, dynamic> json) {
    return PlaceSuggestion(
      id: json['id'] as String,
      name: json['name'] as String,
      subtitle: json['subtitle'] as String? ?? '',
      lat: (json['latitude'] as num).toDouble(),
      lng: (json['longitude'] as num).toDouble(),
    );
  }

  Map<String, dynamic> toJson() => {
    'id': id,
    'name': name,
    'subtitle': subtitle,
    'latitude': lat,
    'longitude': lng,
  };
}

class NavigationStep {
  const NavigationStep({
    required this.instruction,
    required this.distanceMeters,
    required this.latitude,
    required this.longitude,
  });

  final String instruction;
  final int distanceMeters;
  final double latitude;
  final double longitude;

  factory NavigationStep.fromJson(Map<String, dynamic> json) {
    return NavigationStep(
      instruction: json['instruction'] as String,
      distanceMeters: json['distance_meters'] as int? ?? 0,
      latitude: (json['latitude'] as num).toDouble(),
      longitude: (json['longitude'] as num).toDouble(),
    );
  }
}

class RouteCandidate {
  const RouteCandidate({
    required this.id,
    required this.label,
    required this.durationMinutes,
    required this.distanceKm,
    required this.hazardCount,
    required this.isSafer,
    required this.polyline,
    this.geoPolyline = const [],
    this.steps = const [],
  });

  final String id;
  final String label;
  final int durationMinutes;
  final double distanceKm;
  final int hazardCount;
  final bool isSafer;
  final List<OffsetPoint> polyline;
  final List<GeoPoint> geoPolyline;
  final List<NavigationStep> steps;

  factory RouteCandidate.fromJson(Map<String, dynamic> json) {
    final polyline = (json['polyline'] as List<dynamic>? ?? [])
        .cast<Map<String, dynamic>>();
    final steps = (json['steps'] as List<dynamic>? ?? [])
        .cast<Map<String, dynamic>>();

    return RouteCandidate(
      id: json['id'] as String,
      label: json['label'] as String,
      durationMinutes: json['duration_minutes'] as int,
      distanceKm: (json['distance_km'] as num).toDouble(),
      hazardCount: json['hazard_count'] as int? ?? 0,
      isSafer: json['is_safer'] as bool? ?? false,
      polyline: const [],
      geoPolyline: polyline
          .map(
            (point) => GeoPoint(
              latitude: (point['latitude'] as num).toDouble(),
              longitude: (point['longitude'] as num).toDouble(),
            ),
          )
          .toList(growable: false),
      steps: steps
          .map(NavigationStep.fromJson)
          .toList(growable: false),
    );
  }

  List<OffsetPoint> displayPolyline(UserPosition center) {
    if (geoPolyline.isNotEmpty) {
      final mapper = MapCoordinateMapper(center: center);
      return geoPolyline
          .map(
            (point) => mapper.toNormalized(point.latitude, point.longitude),
          )
          .toList(growable: false);
    }

    return polyline;
  }
}

class GeoPoint {
  const GeoPoint({required this.latitude, required this.longitude});

  final double latitude;
  final double longitude;
}

class OffsetPoint {
  const OffsetPoint(this.x, this.y);
  final double x;
  final double y;
}

class ActivityItem {
  const ActivityItem({
    required this.id,
    required this.title,
    required this.subtitle,
    required this.createdAt,
    required this.kind,
  });

  final String id;
  final String title;
  final String subtitle;
  final DateTime createdAt;
  final ActivityKind kind;
}

enum ActivityKind {
  notification,
  myReport,
  verificationRequest,
  comment,
  achievement,
  resolution,
}

class UserProfile {
  const UserProfile({
    required this.name,
    required this.trust,
    required this.levelName,
    required this.levelNumber,
    required this.xp,
    required this.xpToNext,
    required this.progress,
    required this.reportsCount,
    required this.verificationsCount,
    required this.resolvedCount,
    required this.peopleHelped,
    required this.badges,
    required this.leaderboardRank,
  });

  final String name;
  final CgTrustTier trust;
  final String levelName;
  final int levelNumber;
  final int xp;
  final int xpToNext;
  final double progress;
  final int reportsCount;
  final int verificationsCount;
  final int resolvedCount;
  final int peopleHelped;
  final List<BadgeInfo> badges;
  final int leaderboardRank;
}

class BadgeInfo {
  const BadgeInfo({
    required this.id,
    required this.name,
    required this.description,
    required this.earned,
  });

  final String id;
  final String name;
  final String description;
  final bool earned;
}

class LeaderboardEntry {
  const LeaderboardEntry({
    required this.rank,
    required this.name,
    required this.xp,
    this.isCurrentUser = false,
  });

  final int rank;
  final String name;
  final int xp;
  final bool isCurrentUser;
}
