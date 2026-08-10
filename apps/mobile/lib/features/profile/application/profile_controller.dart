import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/network/dio_provider.dart';
import 'package:citygen_mobile/features/profile/data/profile_repository.dart';
import 'package:citygen_mobile/features/profile/domain/citizen_profile.dart';

final profileRepositoryProvider = Provider<ProfileRepository>((ref) {
  return ProfileRepository(ref.watch(dioProvider));
});

class ProfileController extends AsyncNotifier<CitizenProfileSnapshot?> {
  @override
  Future<CitizenProfileSnapshot?> build() async {
    return _load();
  }

  Future<void> refresh() async {
    state = const AsyncLoading();
    state = await AsyncValue.guard(_load);
  }

  Future<bool> updateProfile({
    required String name,
    required String displayName,
    String? bio,
    String? homeCity,
  }) async {
    final repository = ref.read(profileRepositoryProvider);

    try {
      final account = await repository.updateProfile(
        name: name,
        displayName: displayName,
        bio: bio,
        homeCity: homeCity,
      );

      final current = state.value;
      if (current != null) {
        state = AsyncData(
          CitizenProfileSnapshot(
            account: account,
            impact: current.impact,
          ),
        );
      } else {
        await refresh();
      }

      return true;
    } on DioException catch (error) {
      state = AsyncError(
        repository.parseErrorMessage(error) ?? 'Could not update profile.',
        StackTrace.current,
      );
      return false;
    }
  }

  Future<CitizenProfileSnapshot?> _load() async {
    return ref.read(profileRepositoryProvider).fetchProfile();
  }
}

final profileControllerProvider =
    AsyncNotifierProvider<ProfileController, CitizenProfileSnapshot?>(
      ProfileController.new,
    );
