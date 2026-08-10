import 'package:dio/dio.dart';

import 'package:citygen_mobile/features/auth/domain/auth_user.dart';

class AuthRepository {
  AuthRepository(this._dio);

  final Dio _dio;

  Future<AuthSession> register({
    required String name,
    required String email,
    required String password,
    required String passwordConfirmation,
  }) async {
    final response = await _dio.post<Map<String, dynamic>>(
      '/auth/register',
      data: {
        'name': name,
        'email': email,
        'password': password,
        'password_confirmation': passwordConfirmation,
        'device_name': 'citygen-mobile',
      },
    );

    return AuthSession.fromJson(response.data!['data'] as Map<String, dynamic>);
  }

  Future<AuthSession> login({
    required String email,
    required String password,
  }) async {
    final response = await _dio.post<Map<String, dynamic>>(
      '/auth/login',
      data: {
        'email': email,
        'password': password,
        'device_name': 'citygen-mobile',
      },
    );

    return AuthSession.fromJson(response.data!['data'] as Map<String, dynamic>);
  }

  Future<void> requestOtp({required String phone}) async {
    await _dio.post<void>(
      '/auth/otp/request',
      data: {'phone': phone},
    );
  }

  Future<AuthSession> verifyOtp({
    required String phone,
    required String code,
  }) async {
    final response = await _dio.post<Map<String, dynamic>>(
      '/auth/otp/verify',
      data: {
        'phone': phone,
        'code': code,
        'device_name': 'citygen-mobile',
      },
    );

    return AuthSession.fromJson(response.data!['data'] as Map<String, dynamic>);
  }

  Future<AuthSession> socialSignIn({
    required String provider,
    required String idToken,
  }) async {
    final response = await _dio.post<Map<String, dynamic>>(
      '/auth/social/$provider',
      data: {
        'id_token': idToken,
        'device_name': 'citygen-mobile',
      },
    );

    return AuthSession.fromJson(response.data!['data'] as Map<String, dynamic>);
  }

  Future<AuthUser> fetchMe() async {
    final response = await _dio.get<Map<String, dynamic>>('/me');
    return AuthUser.fromJson(response.data!['data'] as Map<String, dynamic>);
  }

  Future<void> logout() async {
    try {
      await _dio.post<void>('/auth/logout');
    } on DioException catch (error) {
      if (error.response?.statusCode != 401) {
        rethrow;
      }
    }
  }

  String? parseErrorMessage(DioException error) {
    final data = error.response?.data;
    if (data is Map<String, dynamic>) {
      final message = data['message'];
      if (message is String && message.isNotEmpty) {
        return message;
      }

      final errors = data['errors'];
      if (errors is Map<String, dynamic>) {
        for (final entry in errors.entries) {
          final value = entry.value;
          if (value is List && value.isNotEmpty) {
            return value.first.toString();
          }
        }
      }
    }

    return 'Something went wrong. Please try again.';
  }
}
