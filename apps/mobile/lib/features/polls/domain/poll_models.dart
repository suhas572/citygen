class PollOption {
  const PollOption({
    required this.uuid,
    required this.label,
    required this.sortOrder,
    this.voteCount,
  });

  final String uuid;
  final String label;
  final int sortOrder;
  final int? voteCount;

  factory PollOption.fromJson(Map<String, dynamic> json) {
    return PollOption(
      uuid: json['uuid'] as String? ?? '',
      label: json['label'] as String? ?? '',
      sortOrder: (json['sort_order'] as num?)?.toInt() ?? 0,
      voteCount: (json['vote_count'] as num?)?.toInt(),
    );
  }
}

class CivicPoll {
  const CivicPoll({
    required this.uuid,
    required this.title,
    this.description,
    required this.status,
    this.opensAt,
    this.closesAt,
    required this.isOpen,
    this.options = const [],
    this.userVoteOptionUuid,
    this.totalVotes,
  });

  final String uuid;
  final String title;
  final String? description;
  final String status;
  final String? opensAt;
  final String? closesAt;
  final bool isOpen;
  final List<PollOption> options;
  final String? userVoteOptionUuid;
  final int? totalVotes;

  bool get hasVoted => userVoteOptionUuid != null;

  factory CivicPoll.fromJson(Map<String, dynamic> json) {
    final options = (json['options'] as List<dynamic>? ?? [])
        .cast<Map<String, dynamic>>();

    return CivicPoll(
      uuid: json['uuid'] as String? ?? '',
      title: json['title'] as String? ?? '',
      description: json['description'] as String?,
      status: json['status'] as String? ?? 'draft',
      opensAt: json['opens_at'] as String?,
      closesAt: json['closes_at'] as String?,
      isOpen: json['is_open'] as bool? ?? false,
      options: options.map(PollOption.fromJson).toList(growable: false),
      userVoteOptionUuid: json['user_vote_option_uuid'] as String?,
      totalVotes: (json['total_votes'] as num?)?.toInt(),
    );
  }
}
