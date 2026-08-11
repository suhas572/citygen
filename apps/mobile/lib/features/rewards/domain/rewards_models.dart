class WeeklyChallenge {
  const WeeklyChallenge({
    required this.slug,
    required this.title,
    required this.description,
    required this.target,
    required this.progress,
    required this.coinReward,
    required this.completed,
  });

  final String slug;
  final String title;
  final String description;
  final int target;
  final int progress;
  final int coinReward;
  final bool completed;

  double get progressRatio => target == 0 ? 0 : progress / target;

  factory WeeklyChallenge.fromJson(Map<String, dynamic> json) {
    return WeeklyChallenge(
      slug: json['slug'] as String,
      title: json['title'] as String,
      description: json['description'] as String,
      target: json['target'] as int? ?? 1,
      progress: json['progress'] as int? ?? 0,
      coinReward: json['coin_reward'] as int? ?? 0,
      completed: json['completed'] as bool? ?? false,
    );
  }
}

class CivicCoinBalance {
  const CivicCoinBalance({required this.balance});

  final int balance;

  factory CivicCoinBalance.fromJson(Map<String, dynamic> json) {
    return CivicCoinBalance(balance: json['balance'] as int? ?? 0);
  }
}
