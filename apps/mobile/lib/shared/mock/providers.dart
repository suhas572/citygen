import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/features/map/application/map_filters_controller.dart';
import 'package:citygen_mobile/features/map/application/map_reports_controller.dart';
import 'package:citygen_mobile/features/report/application/categories_controller.dart';
import 'package:citygen_mobile/shared/mock/mock_city.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

final categoriesProvider = Provider<List<ReportCategory>>(
  (ref) => ref.watch(categoriesControllerProvider).maybeWhen(
    data: (categories) => categories,
    orElse: () => List.unmodifiable(MockCity.categories),
  ),
);

final reportsProvider = Provider<List<CivicReport>>((ref) {
  return ref.watch(mapReportsControllerProvider).maybeWhen(
    data: (reports) => reports,
    orElse: () => MockCity.seedReports(),
  );
});

final filteredReportsProvider = Provider<List<CivicReport>>((ref) {
  final reports = ref.watch(reportsProvider);
  final filters = ref.watch(mapFiltersProvider);
  if (!filters.isActive) return reports;
  return [
    for (final report in reports)
      if (filters.matches(report)) report,
  ];
});

final reportsNotifierProvider = Provider<MapReportsController>(
  (ref) => ref.read(mapReportsControllerProvider.notifier),
);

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
