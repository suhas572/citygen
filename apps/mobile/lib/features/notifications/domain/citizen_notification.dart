class CitizenNotification {
  const CitizenNotification({
    required this.uuid,
    required this.type,
    required this.title,
    this.body,
    this.readAt,
    required this.createdAt,
    this.reportUuid,
  });

  final String uuid;
  final String type;
  final String title;
  final String? body;
  final DateTime? readAt;
  final DateTime createdAt;
  final String? reportUuid;

  bool get isUnread => readAt == null;

  factory CitizenNotification.fromJson(Map<String, dynamic> json) {
    final data = json['data'] as Map<String, dynamic>?;

    return CitizenNotification(
      uuid: json['uuid'] as String,
      type: json['type'] as String,
      title: json['title'] as String,
      body: json['body'] as String?,
      readAt: json['read_at'] != null
          ? DateTime.parse(json['read_at'] as String)
          : null,
      createdAt: DateTime.parse(json['created_at'] as String),
      reportUuid: data?['report_uuid'] as String?,
    );
  }
}

class NotificationPreferences {
  const NotificationPreferences({
    required this.nearbyHazards,
    required this.reportUpdates,
    required this.verificationRequests,
    required this.comments,
    required this.resolution,
    required this.navigationHazards,
    required this.badges,
    required this.challenges,
    required this.governmentUpdates,
    required this.systemAnnouncements,
    required this.pushEnabled,
  });

  final bool nearbyHazards;
  final bool reportUpdates;
  final bool verificationRequests;
  final bool comments;
  final bool resolution;
  final bool navigationHazards;
  final bool badges;
  final bool challenges;
  final bool governmentUpdates;
  final bool systemAnnouncements;
  final bool pushEnabled;

  factory NotificationPreferences.fromJson(Map<String, dynamic> json) {
    return NotificationPreferences(
      nearbyHazards: json['nearby_hazards'] as bool? ?? true,
      reportUpdates: json['report_updates'] as bool? ?? true,
      verificationRequests: json['verification_requests'] as bool? ?? true,
      comments: json['comments'] as bool? ?? true,
      resolution: json['resolution'] as bool? ?? true,
      navigationHazards: json['navigation_hazards'] as bool? ?? true,
      badges: json['badges'] as bool? ?? true,
      challenges: json['challenges'] as bool? ?? true,
      governmentUpdates: json['government_updates'] as bool? ?? true,
      systemAnnouncements: json['system_announcements'] as bool? ?? true,
      pushEnabled: json['push_enabled'] as bool? ?? true,
    );
  }
}
