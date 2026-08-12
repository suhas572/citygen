import 'package:flutter_test/flutter_test.dart';

import 'package:citygen_mobile/features/polls/domain/poll_models.dart';

void main() {
  test('CivicPoll parses options and vote state', () {
    final poll = CivicPoll.fromJson({
      'uuid': 'poll-1',
      'title': 'Bike lanes',
      'status': 'active',
      'is_open': true,
      'user_vote_option_uuid': 'opt-1',
      'total_votes': 12,
      'options': [
        {
          'uuid': 'opt-1',
          'label': 'Yes',
          'sort_order': 0,
          'vote_count': 8,
        },
        {
          'uuid': 'opt-2',
          'label': 'No',
          'sort_order': 1,
          'vote_count': 4,
        },
      ],
    });

    expect(poll.hasVoted, isTrue);
    expect(poll.options.first.voteCount, 8);
    expect(poll.totalVotes, 12);
  });

  test('PollOption parses label and sort order', () {
    final option = PollOption.fromJson({
      'uuid': 'opt-1',
      'label': 'Extend hours',
      'sort_order': 2,
    });

    expect(option.label, 'Extend hours');
    expect(option.sortOrder, 2);
  });
}
