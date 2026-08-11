class ProfileDetails {
  const ProfileDetails({
    required this.displayName,
    this.avatarUrl,
    this.bio,
    this.homeCity,
  });

  final String displayName;
  final String? avatarUrl;
  final String? bio;
  final String? homeCity;

  factory ProfileDetails.fromJson(Map<String, dynamic> json) {
    return ProfileDetails(
      displayName: json['display_name'] as String? ?? '',
      avatarUrl: json['avatar_url'] as String?,
      bio: json['bio'] as String?,
      homeCity: json['home_city'] as String?,
    );
  }

  ProfileDetails copyWith({
    String? displayName,
    String? avatarUrl,
    String? bio,
    String? homeCity,
  }) {
    return ProfileDetails(
      displayName: displayName ?? this.displayName,
      avatarUrl: avatarUrl ?? this.avatarUrl,
      bio: bio ?? this.bio,
      homeCity: homeCity ?? this.homeCity,
    );
  }
}

class CitizenAccount {
  const CitizenAccount({
    required this.uuid,
    required this.name,
    this.email,
    this.phone,
    required this.status,
    required this.profile,
  });

  final String uuid;
  final String name;
  final String? email;
  final String? phone;
  final String status;
  final ProfileDetails profile;

  String get displayLabel =>
      profile.displayName.isNotEmpty ? profile.displayName : name;

  factory CitizenAccount.fromJson(Map<String, dynamic> json) {
    return CitizenAccount(
      uuid: json['uuid'] as String,
      name: json['name'] as String,
      email: json['email'] as String?,
      phone: json['phone'] as String?,
      status: json['status'] as String? ?? 'active',
      profile: ProfileDetails.fromJson(
        json['profile'] as Map<String, dynamic>? ?? {},
      ),
    );
  }
}

class CitizenReputation {
  const CitizenReputation({
    required this.score,
    required this.tier,
  });

  final int score;
  final String tier;

  factory CitizenReputation.fromJson(Map<String, dynamic> json) {
    return CitizenReputation(
      score: json['score'] as int? ?? 0,
      tier: json['tier'] as String? ?? 'newbie',
    );
  }
}

class CitizenImpact {
  const CitizenImpact({
    required this.reportsCount,
    required this.verificationsCount,
    required this.resolvedCount,
    required this.peopleHelped,
    required this.trustLabel,
    required this.levelNumber,
    required this.levelName,
    required this.xp,
    required this.xpToNext,
    required this.progress,
    this.leaderboardRank,
    this.reputation,
  });

  final int reportsCount;
  final int verificationsCount;
  final int resolvedCount;
  final int peopleHelped;
  final String trustLabel;
  final int levelNumber;
  final String levelName;
  final int xp;
  final int xpToNext;
  final double progress;
  final int? leaderboardRank;
  final CitizenReputation? reputation;

  factory CitizenImpact.fromJson(Map<String, dynamic> json) {
    final level = json['level'] as Map<String, dynamic>? ?? {};
    final reputationJson = json['reputation'] as Map<String, dynamic>?;

    return CitizenImpact(
      reportsCount: json['reports_count'] as int? ?? 0,
      verificationsCount: json['verifications_count'] as int? ?? 0,
      resolvedCount: json['resolved_count'] as int? ?? 0,
      peopleHelped: json['people_helped'] as int? ?? 0,
      trustLabel: json['trust_label'] as String? ?? 'New citizen',
      levelNumber: level['number'] as int? ?? 1,
      levelName: level['name'] as String? ?? 'Observer',
      xp: level['xp'] as int? ?? 0,
      xpToNext: level['xp_to_next'] as int? ?? 100,
      progress: (level['progress'] as num?)?.toDouble() ?? 0,
      leaderboardRank: json['leaderboard_rank'] as int?,
      reputation: reputationJson == null
          ? null
          : CitizenReputation.fromJson(reputationJson),
    );
  }
}

class CitizenProfileSnapshot {
  const CitizenProfileSnapshot({
    required this.account,
    required this.impact,
  });

  final CitizenAccount account;
  final CitizenImpact impact;
}
