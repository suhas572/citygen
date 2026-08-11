import 'package:citygen_mobile/shared/mock/models.dart';

class CitizenBadge {
  const CitizenBadge({
    required this.slug,
    required this.name,
    required this.description,
    this.iconKey,
    required this.earned,
    this.earnedAt,
    required this.progress,
    required this.target,
  });

  final String slug;
  final String name;
  final String description;
  final String? iconKey;
  final bool earned;
  final DateTime? earnedAt;
  final int progress;
  final int target;

  factory CitizenBadge.fromJson(Map<String, dynamic> json) {
    return CitizenBadge(
      slug: json['slug'] as String,
      name: json['name'] as String,
      description: json['description'] as String,
      iconKey: json['icon_key'] as String?,
      earned: json['earned'] as bool? ?? false,
      earnedAt: json['earned_at'] != null
          ? DateTime.tryParse(json['earned_at'] as String)
          : null,
      progress: json['progress'] as int? ?? 0,
      target: json['target'] as int? ?? 1,
    );
  }

  BadgeInfo toBadgeInfo() {
    return BadgeInfo(
      id: slug,
      name: name,
      description: description,
      earned: earned,
    );
  }
}
