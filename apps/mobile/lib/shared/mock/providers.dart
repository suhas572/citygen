import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/design/tokens/cg_enums.dart';
import 'package:citygen_mobile/features/report/application/categories_controller.dart';
import 'package:citygen_mobile/shared/mock/mock_city.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

final categoriesProvider = Provider<List<ReportCategory>>(
  (ref) => ref.watch(categoriesControllerProvider).maybeWhen(
    data: (categories) => categories,
    orElse: () => List.unmodifiable(MockCity.categories),
  ),
);

final reportsProvider =
    StateNotifierProvider<ReportsNotifier, List<CivicReport>>(
      (ref) => ReportsNotifier(),
    );

class ReportsNotifier extends StateNotifier<List<CivicReport>> {
  ReportsNotifier() : super(MockCity.seedReports());

  CivicReport? byId(String id) {
    for (final report in state) {
      if (report.id == id) return report;
    }
    return null;
  }

  void verify(String id, {required bool stillThere}) {
    state = [
      for (final report in state)
        if (report.id == id)
          report.copyWith(
            confirmations: stillThere
                ? report.confirmations + 1
                : report.confirmations,
            verification: stillThere
                ? CgVerificationState.recentlyConfirmed
                : CgVerificationState.unverified,
            status: stillThere
                ? CgReportMarkerStatus.confirmed
                : CgReportMarkerStatus.active,
          )
        else
          report,
    ];
  }

  CivicReport addReport({
    required ReportCategory category,
    required CgSeverity severity,
    String? description,
  }) {
    final report = CivicReport(
      id: 'r${state.length + 1}_${DateTime.now().millisecondsSinceEpoch}',
      categoryId: category.id,
      categoryName: category.name,
      iconKey: category.iconKey,
      severity: severity,
      lat: 0.50,
      lng: 0.52,
      reportedAt: DateTime.now(),
      confirmations: 0,
      distanceMeters: 20,
      description: description,
      reporterName: MockCity.profile.name,
      reporterTrust: MockCity.profile.trust,
    );
    state = [report, ...state];
    return report;
  }

  void addCreatedReport(CivicReport report) {
    state = [report, ...state];
  }
}

final selectedReportIdProvider = StateProvider<String?>((ref) => null);

final mapUiStateProvider = StateProvider<MapUiState>(
  (ref) => MapUiState.normal,
);

enum MapUiState {
  normal,
  loading,
  locating,
  locationDisabled,
  permissionDenied,
  offline,
  empty,
}

final activityProvider = Provider<List<ActivityItem>>(
  (ref) => MockCity.activity(),
);

final profileProvider = Provider<UserProfile>((ref) => MockCity.profile);

final leaderboardProvider = Provider<List<LeaderboardEntry>>(
  (ref) => MockCity.leaderboard,
);

final placesProvider = Provider<List<PlaceSuggestion>>(
  (ref) => MockCity.places,
);

final recentPlacesProvider = Provider<List<PlaceSuggestion>>(
  (ref) => MockCity.recentDestinations,
);

class NavigationSession {
  const NavigationSession({
    required this.destination,
    required this.route,
    this.warningShown = false,
  });

  final PlaceSuggestion destination;
  final RouteCandidate route;
  final bool warningShown;

  NavigationSession copyWith({bool? warningShown}) {
    return NavigationSession(
      destination: destination,
      route: route,
      warningShown: warningShown ?? this.warningShown,
    );
  }
}

final navigationSessionProvider = StateProvider<NavigationSession?>(
  (ref) => null,
);

final lastXpToastProvider = StateProvider<int?>((ref) => null);

final welcomeSeenProvider = StateProvider<bool>((ref) => false);

final locationPrimerSeenProvider = StateProvider<bool>((ref) => false);
