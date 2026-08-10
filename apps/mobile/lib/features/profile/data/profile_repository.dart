import 'package:dio/dio.dart';

import 'package:citygen_mobile/features/auth/data/auth_repository.dart';
import 'package:citygen_mobile/features/profile/domain/citizen_profile.dart';

class ProfileRepository {
  ProfileRepository(this._dio);

  final Dio _dio;

  Future<CitizenProfileSnapshot> fetchProfile() async {
    final accountResponse = await _dio.get<Map<String, dynamic>>('/me');
    final impactResponse = await _dio.get<Map<String, dynamic>>('/me/impact');

    return CitizenProfileSnapshot(
      account: CitizenAccount.fromJson(
        accountResponse.data!['data'] as Map<String, dynamic>,
      ),
      impact: CitizenImpact.fromJson(
        impactResponse.data!['data'] as Map<String, dynamic>,
      ),
    );
  }

  Future<CitizenAccount> updateProfile({
    String? name,
    String? displayName,
    String? bio,
    String? homeCity,
  }) async {
    final response = await _dio.patch<Map<String, dynamic>>(
      '/me',
      data: {
        'name': name,
        'display_name': displayName,
        'bio': bio,
        'home_city': homeCity,
      },
    );

    return CitizenAccount.fromJson(
      response.data!['data'] as Map<String, dynamic>,
    );
  }

  String? parseErrorMessage(DioException error) {
    return AuthRepository(_dio).parseErrorMessage(error);
  }
}
