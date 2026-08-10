import 'package:flutter_test/flutter_test.dart';

import 'package:citygen_mobile/shared/mock/models.dart';

void main() {
  test('ReportComment parses API payload', () {
    final comment = ReportComment.fromJson({
      'uuid': 'comment-uuid',
      'body': 'Still there this morning.',
      'is_official': false,
      'author': {
        'uuid': 'user-uuid',
        'display_name': 'Asha K.',
      },
      'created_at': '2026-08-10T12:00:00Z',
    });

    expect(comment.id, 'comment-uuid');
    expect(comment.author, 'Asha K.');
    expect(comment.authorId, 'user-uuid');
    expect(comment.body, 'Still there this morning.');
  });
}
