import 'package:dio/dio.dart';

import 'package:citygen_mobile/features/navigation/data/navigation_repository.dart';
import 'package:citygen_mobile/features/navigation/domain/route_calculation_result.dart';
import 'package:citygen_mobile/shared/mock/mock_city.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

class TestNavigationRepository extends NavigationRepository {
  TestNavigationRepository() : super(Dio(BaseOptions(baseUrl: 'http://localhost')));

  @override
  Future<List<PlaceSuggestion>> searchPlaces({
    required String query,
    double? latitude,
    double? longitude,
  }) async {
    final needle = query.trim().toLowerCase();
    if (needle.isEmpty) {
      return List.unmodifiable(MockCity.places);
    }

    return MockCity.places
        .where((place) => place.name.toLowerCase().contains(needle))
        .toList(growable: false);
  }

  @override
  Future<List<PlaceSuggestion>> fetchSuggestedPlaces() async {
    return List.unmodifiable(MockCity.places);
  }

  @override
  Future<RouteCalculationResult> calculateRoutes({
    required double originLatitude,
    required double originLongitude,
    required PlaceSuggestion destination,
  }) async {
    final routes = MockCity.routesTo(destination);
    String? recommendedRouteId;

    for (final route in routes) {
      if (route.isSafer) {
        recommendedRouteId = route.id;
        break;
      }
    }

    return RouteCalculationResult(
      routes: routes,
      recommendedRouteId: recommendedRouteId,
    );
  }

  @override
  Future<String> startNavigationSession({
    required PlaceSuggestion destination,
    required RouteCandidate route,
  }) async {
    return 'test-session-uuid';
  }

  @override
  Future<void> endNavigationSession({
    required String sessionUuid,
    required String status,
  }) async {}
}
