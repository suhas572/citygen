import 'package:flutter_test/flutter_test.dart';

import 'package:citygen_mobile/features/profile/domain/citizen_profile.dart';

void main() {
  test('CitizenAccount parses nested profile payload', () {
    final account = CitizenAccount.fromJson({
      'uuid': '11111111-1111-1111-1111-111111111111',
      'name': 'Asha Kumar',
      'email': 'asha@example.com',
      'status': 'active',
      'profile': {
        'display_name': 'Asha K.',
        'avatar_url': null,
        'bio': 'Neighborhood helper',
        'home_city': 'San Francisco',
      },
    });

    expect(account.displayLabel, 'Asha K.');
    expect(account.profile.homeCity, 'San Francisco');
  });

  test('CitizenImpact parses level scaffold', () {
    final impact = CitizenImpact.fromJson({
      'reports_count': 2,
      'verifications_count': 1,
      'resolved_count': 0,
      'people_helped': 5,
      'trust_label': 'New citizen',
      'level': {
        'number': 1,
        'name': 'Observer',
        'xp': 0,
        'xp_to_next': 100,
        'progress': 0,
      },
      'leaderboard_rank': null,
    });

    expect(impact.reportsCount, 2);
    expect(impact.levelName, 'Observer');
    expect(impact.trustLabel, 'New citizen');
  });
}
