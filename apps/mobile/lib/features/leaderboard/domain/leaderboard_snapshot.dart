import 'package:citygen_mobile/shared/mock/models.dart';

enum LeaderboardPeriod {
  week('week'),
  month('month'),
  all('all');

  const LeaderboardPeriod(this.apiValue);

  final String apiValue;
}

class LeaderboardSnapshot {
  const LeaderboardSnapshot({
    required this.period,
    required this.entries,
    this.currentUserRank,
  });

  final LeaderboardPeriod period;
  final List<LeaderboardEntry> entries;
  final int? currentUserRank;

  factory LeaderboardSnapshot.fromJson(
    Map<String, dynamic> json,
    LeaderboardPeriod period,
  ) {
    final entries = (json['entries'] as List<dynamic>? ?? [])
        .cast<Map<String, dynamic>>()
        .map(
          (entry) => LeaderboardEntry(
            rank: entry['rank'] as int,
            name: entry['display_name'] as String,
            xp: entry['xp'] as int,
            isCurrentUser: entry['is_current_user'] as bool? ?? false,
          ),
        )
        .toList(growable: false);

    return LeaderboardSnapshot(
      period: period,
      entries: entries,
      currentUserRank: json['current_user_rank'] as int?,
    );
  }
}
