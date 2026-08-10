import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';

import 'package:citygen_mobile/core/storage/secure_token_storage.dart';
import 'package:citygen_mobile/features/auth/application/auth_controller.dart';
import 'package:citygen_mobile/features/auth/data/auth_repository.dart';
import 'package:citygen_mobile/features/auth/domain/auth_user.dart';
import 'package:citygen_mobile/features/profile/application/profile_controller.dart';
import 'package:citygen_mobile/features/profile/domain/citizen_profile.dart';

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

class TestProfileController extends ProfileController {
  @override
  Future<CitizenProfileSnapshot?> build() async => _snapshot();

  @override
  Future<void> refresh() async {
    state = AsyncData(await _snapshot());
  }

  Future<CitizenProfileSnapshot> _snapshot() async {
    return const CitizenProfileSnapshot(
      account: CitizenAccount(
        uuid: 'test-user-uuid',
        name: 'Test Citizen',
        email: 'test@example.com',
        status: 'active',
        profile: ProfileDetails(
          displayName: 'Test Citizen',
          bio: 'Helping the city.',
          homeCity: 'San Francisco',
        ),
      ),
      impact: CitizenImpact(
        reportsCount: 3,
        verificationsCount: 2,
        resolvedCount: 1,
        peopleHelped: 12,
        trustLabel: 'Reliable',
        levelNumber: 4,
        levelName: 'Guardian',
        xp: 240,
        xpToNext: 300,
        progress: 0.8,
        leaderboardRank: 8,
      ),
    );
  }
}

List<Override> authenticatedAppOverrides() {
  return [
    authBootstrapProvider.overrideWith((ref) async {}),
    authControllerProvider.overrideWith((ref) => TestAuthController()),
    profileControllerProvider.overrideWith(TestProfileController.new),
  ];
}

List<Override> unauthenticatedAppOverrides() {
  return [
    authBootstrapProvider.overrideWith((ref) async {}),
    authControllerProvider.overrideWith((ref) => UnauthenticatedAuthController()),
  ];
}
