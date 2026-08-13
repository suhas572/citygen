import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/network/dio_provider.dart';
import 'package:citygen_mobile/core/storage/secure_token_storage.dart';
import 'package:citygen_mobile/features/auth/data/auth_repository.dart';
import 'package:citygen_mobile/features/auth/domain/auth_user.dart';

enum AuthStatus { unknown, authenticated, unauthenticated }

class AuthState {
  const AuthState({
    this.status = AuthStatus.unknown,
    this.token,
    this.user,
    this.isLoading = false,
    this.errorMessage,
  });

  final AuthStatus status;
  final String? token;
  final AuthUser? user;
  final bool isLoading;
  final String? errorMessage;

  bool get isAuthenticated =>
      status == AuthStatus.authenticated && token != null && user != null;

  AuthState copyWith({
    AuthStatus? status,
    String? token,
    AuthUser? user,
    bool? isLoading,
    String? errorMessage,
    bool clearError = false,
  }) {
    return AuthState(
      status: status ?? this.status,
      token: token ?? this.token,
      user: user ?? this.user,
      isLoading: isLoading ?? this.isLoading,
      errorMessage: clearError ? null : (errorMessage ?? this.errorMessage),
    );
  }
}

final authRepositoryProvider = Provider<AuthRepository>((ref) {
  return AuthRepository(ref.watch(dioProvider));
});

class AuthController extends StateNotifier<AuthState> {
  AuthController(this._repository, this._storage) : super(const AuthState());

  final AuthRepository _repository;
  final SecureTokenStorage _storage;

  Future<void> bootstrap() async {
    state = state.copyWith(isLoading: true, clearError: true);

    final token = await _storage.readToken();
    if (token == null || token.isEmpty) {
      state = const AuthState(status: AuthStatus.unauthenticated);
      return;
    }

    state = state.copyWith(token: token, status: AuthStatus.authenticated);

    try {
      final user = await _repository.fetchMe();
      state = AuthState(
        status: AuthStatus.authenticated,
        token: token,
        user: user,
      );
    } on DioException {
      await _storage.clearToken();
      state = const AuthState(status: AuthStatus.unauthenticated);
    }
  }

  Future<bool> register({
    required String name,
    required String email,
    required String password,
    required String passwordConfirmation,
  }) {
    return _authenticate(
      () => _repository.register(
        name: name,
        email: email,
        password: password,
        passwordConfirmation: passwordConfirmation,
      ),
    );
  }

  Future<bool> login({required String email, required String password}) {
    return _authenticate(
      () => _repository.login(email: email, password: password),
    );
  }

  Future<bool> verifyOtp({required String phone, required String code}) {
    return _authenticate(
      () => _repository.verifyOtp(phone: phone, code: code),
    );
  }

  Future<bool> socialSignIn({
    required String provider,
    required String idToken,
  }) {
    return _authenticate(
      () => _repository.socialSignIn(provider: provider, idToken: idToken),
    );
  }

  Future<bool> requestOtp(String phone) async {
    state = state.copyWith(isLoading: true, clearError: true);

    try {
      await _repository.requestOtp(phone: phone);
      state = state.copyWith(isLoading: false);
      return true;
    } on DioException catch (error) {
      state = state.copyWith(
        isLoading: false,
        errorMessage: _repository.parseErrorMessage(error),
      );
      return false;
    }
  }

  Future<void> logout() async {
    try {
      await _repository.logout();
    } catch (_) {
      // Local sign-out still proceeds if the network call fails.
    }

    await _storage.clearToken();
    state = const AuthState(status: AuthStatus.unauthenticated);
  }

  Future<bool> _authenticate(Future<AuthSession> Function() action) async {
    state = state.copyWith(isLoading: true, clearError: true);

    try {
      final session = await action();
      await _storage.writeToken(session.token);
      state = AuthState(
        status: AuthStatus.authenticated,
        token: session.token,
        user: session.user,
      );
      return true;
    } on DioException catch (error) {
      state = state.copyWith(
        status: AuthStatus.unauthenticated,
        isLoading: false,
        errorMessage: _repository.parseErrorMessage(error),
      );
      return false;
    }
  }
}

final authControllerProvider =
    StateNotifierProvider<AuthController, AuthState>((ref) {
      return AuthController(
        ref.watch(authRepositoryProvider),
        ref.watch(secureTokenStorageProvider),
      );
    });

final authBootstrapProvider = FutureProvider<void>((ref) async {
  // Defer auth state updates until after this provider finishes building.
  await Future<void>(() async {
    await ref.read(authControllerProvider.notifier).bootstrap();
  });
});
