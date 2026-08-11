import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';

import 'package:citygen_mobile/core/location/user_position.dart';
import 'package:citygen_mobile/core/storage/secure_token_storage.dart';
import 'package:citygen_mobile/features/auth/application/auth_controller.dart';
import 'package:citygen_mobile/features/auth/data/auth_repository.dart';
import 'package:citygen_mobile/features/auth/domain/auth_user.dart';
import 'package:citygen_mobile/features/map/application/location_controller.dart';
import 'package:citygen_mobile/features/map/application/map_reports_controller.dart';
import 'package:citygen_mobile/features/navigation/application/destination_search_controller.dart';
import 'package:citygen_mobile/features/navigation/application/navigation_repository_provider.dart';
import 'package:citygen_mobile/features/navigation/application/recent_destinations_controller.dart';
import 'package:citygen_mobile/features/badges/application/badges_controller.dart';
import 'package:citygen_mobile/features/rewards/application/rewards_controller.dart';
import 'package:citygen_mobile/features/rewards/domain/rewards_models.dart';
import 'package:citygen_mobile/features/leaderboard/application/leaderboard_controller.dart';
import 'package:citygen_mobile/features/leaderboard/domain/leaderboard_snapshot.dart';
import 'package:citygen_mobile/features/notifications/application/notifications_controller.dart';
import 'package:citygen_mobile/features/profile/application/profile_controller.dart';
import 'package:citygen_mobile/features/profile/domain/citizen_profile.dart';
import 'package:citygen_mobile/features/report/application/categories_controller.dart';
import 'package:citygen_mobile/features/report/application/report_detail_controller.dart';
import 'package:citygen_mobile/features/report/domain/report_detail.dart';
import 'package:citygen_mobile/shared/mock/mock_city.dart';
import 'package:citygen_mobile/shared/mock/models.dart';
import 'package:citygen_mobile/shared/mock/providers.dart';

import 'fake_location_service.dart';
import 'test_navigation_repository.dart';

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

class TestRewardsController extends RewardsController {
  @override
  Future<RewardsSnapshot> build() async {
    return const RewardsSnapshot(
      challenges: [
        WeeklyChallenge(
          slug: 'weekly-reporter',
          title: 'Weekly Reporter',
          description: 'Submit 3 hazard reports this week.',
          target: 3,
          progress: 1,
          coinReward: 15,
          completed: false,
        ),
      ],
      coinBalance: 24,
    );
  }

  @override
  Future<void> refresh() async {}
}

class TestLeaderboardController extends LeaderboardController {
  @override
  Future<LeaderboardSnapshot> build(LeaderboardPeriod period) async {
    return LeaderboardSnapshot(
      period: period,
      entries: List.unmodifiable(MockCity.leaderboard),
      currentUserRank: MockCity.profile.leaderboardRank,
    );
  }

  @override
  Future<void> refresh() async {}
}

class TestBadgesController extends BadgesController {
  @override
  Future<List<BadgeInfo>> build() async {
    return List.unmodifiable(MockCity.profile.badges);
  }

  @override
  Future<void> refresh() async {}
}

class TestNotificationsController extends NotificationsController {
  @override
  Future<List<ActivityItem>> build() async {
    return List.unmodifiable(MockCity.activity());
  }

  @override
  Future<void> refresh() async {}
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

class TestCategoriesController extends CategoriesController {
  @override
  Future<List<ReportCategory>> build() async {
    return List.unmodifiable(MockCity.categories);
  }

  @override
  Future<void> refresh() async {}
}

class TestReportDetailController extends ReportDetailController {
  @override
  Future<ReportDetail> build(String reportId) async {
    final report = MockCity.seedReports().firstWhere(
      (item) => item.id == reportId,
      orElse: () => MockCity.seedReports().first,
    );
    return ReportDetail.fromCivicReport(report);
  }

  @override
  Future<void> refresh() async {}
}

class TestMapReportsController extends MapReportsController {
  @override
  Future<List<CivicReport>> build() async {
    return List.unmodifiable(MockCity.seedReports());
  }

  @override
  Future<void> refresh() async {}
}

class TestLocationController extends LocationController {
  TestLocationController() : super(FakeLocationService()) {
    state = const LocationSnapshot(
      state: LocationAccessState.ready,
      position: UserPosition.fallback,
    );
  }

  @override
  Future<void> initialize() async {}

  @override
  Future<void> requestPermission() async {}

  @override
  Future<void> refresh({LocationAccessState? access}) async {}
}

class TestDestinationSearchController extends DestinationSearchController {
  @override
  DestinationSearchState build() {
    return DestinationSearchState(
      suggested: List.unmodifiable(MockCity.places),
    );
  }

  @override
  Future<void> updateQuery(String query) async {
    final results = query.isEmpty
        ? <PlaceSuggestion>[]
        : MockCity.places
              .where(
                (place) =>
                    place.name.toLowerCase().contains(query.toLowerCase()),
              )
              .toList(growable: false);

    state = state.copyWith(
      query: query,
      results: results,
      isSearching: false,
    );
  }
}

class TestRecentDestinationsController extends RecentDestinationsController {
  @override
  Future<List<PlaceSuggestion>> build() async {
    return List.unmodifiable(MockCity.recentDestinations);
  }

  @override
  Future<void> remember(PlaceSuggestion place) async {}
}

List<Override> authenticatedAppOverrides() {
  return [
    authBootstrapProvider.overrideWith((ref) async {}),
    authControllerProvider.overrideWith((ref) => TestAuthController()),
    profileControllerProvider.overrideWith(TestProfileController.new),
    categoriesControllerProvider.overrideWith(TestCategoriesController.new),
    mapReportsControllerProvider.overrideWith(TestMapReportsController.new),
    reportDetailControllerProvider.overrideWith(TestReportDetailController.new),
    locationControllerProvider.overrideWith((ref) => TestLocationController()),
    destinationSearchControllerProvider.overrideWith(
      TestDestinationSearchController.new,
    ),
    recentDestinationsControllerProvider.overrideWith(
      TestRecentDestinationsController.new,
    ),
    navigationRepositoryProvider.overrideWith(
      (ref) => TestNavigationRepository(),
    ),
    notificationsControllerProvider.overrideWith(
      TestNotificationsController.new,
    ),
    badgesControllerProvider.overrideWith(TestBadgesController.new),
    leaderboardControllerProvider.overrideWith(TestLeaderboardController.new),
    rewardsControllerProvider.overrideWith(TestRewardsController.new),
    locationPrimerSeenProvider.overrideWith((ref) => true),
  ];
}

List<Override> unauthenticatedAppOverrides() {
  return [
    authBootstrapProvider.overrideWith((ref) async {}),
    authControllerProvider.overrideWith((ref) => UnauthenticatedAuthController()),
  ];
}
