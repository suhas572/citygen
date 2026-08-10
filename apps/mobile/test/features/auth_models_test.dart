import 'package:flutter_test/flutter_test.dart';

import 'package:citygen_mobile/features/auth/domain/auth_user.dart';

void main() {
  test('AuthUser parses API payload', () {
    final user = AuthUser.fromJson({
      'uuid': '11111111-1111-1111-1111-111111111111',
      'name': 'Asha Kumar',
      'email': 'asha@example.com',
      'phone': null,
      'status': 'active',
    });

    expect(user.uuid, '11111111-1111-1111-1111-111111111111');
    expect(user.name, 'Asha Kumar');
    expect(user.email, 'asha@example.com');
    expect(user.status, 'active');
  });

  test('AuthSession parses token response', () {
    final session = AuthSession.fromJson({
      'token': 'abc123',
      'token_type': 'Bearer',
      'user': {
        'uuid': '11111111-1111-1111-1111-111111111111',
        'name': 'Asha Kumar',
        'email': 'asha@example.com',
        'status': 'active',
      },
    });

    expect(session.token, 'abc123');
    expect(session.user.name, 'Asha Kumar');
  });
}
