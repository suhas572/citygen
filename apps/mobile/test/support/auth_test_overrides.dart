import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';

import 'package:citygen_mobile/core/storage/secure_token_storage.dart';
import 'package:citygen_mobile/features/auth/application/auth_controller.dart';
import 'package:citygen_mobile/features/auth/data/auth_repository.dart';
import 'package:citygen_mobile/features/auth/domain/auth_user.dart';

class InMemorySecureTokenStorage extends SecureTokenStorage {
  InMemorySecureTokenStorage() : super(storage: const FlutterSecureStorage());

  String? _token = 'test-token';

  @override
  Future<String?> readToken() async => _token;

  @override
  Future<void> writeToken(String token) async {
    _token = token;
  }

  @override
  Future<void> clearToken() async {
    _token = null;
  }
}

class TestAuthController extends AuthController {
  TestAuthController()
    : super(
        AuthRepository(Dio(BaseOptions(baseUrl: 'http://localhost'))),
        InMemorySecureTokenStorage(),
      ) {
    state = const AuthState(
      status: AuthStatus.authenticated,
      token: 'test-token',
      user: AuthUser(
        uuid: 'test-user-uuid',
        name: 'Test Citizen',
        email: 'test@example.com',
        status: 'active',
      ),
    );
  }

  @override
  Future<void> bootstrap() async {}
}

class UnauthenticatedAuthController extends AuthController {
  UnauthenticatedAuthController()
    : super(
        AuthRepository(Dio(BaseOptions(baseUrl: 'http://localhost'))),
        InMemorySecureTokenStorage(),
      ) {
    state = const AuthState(status: AuthStatus.unauthenticated);
  }

  @override
  Future<void> bootstrap() async {
    state = const AuthState(status: AuthStatus.unauthenticated);
  }
}

List<Override> authenticatedAppOverrides() {
  return [
    authBootstrapProvider.overrideWith((ref) async {}),
    authControllerProvider.overrideWith((ref) => TestAuthController()),
  ];
}

List<Override> unauthenticatedAppOverrides() {
  return [
    authBootstrapProvider.overrideWith((ref) async {}),
    authControllerProvider.overrideWith((ref) => UnauthenticatedAuthController()),
  ];
}
