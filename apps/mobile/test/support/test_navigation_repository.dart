import 'package:dio/dio.dart';

import 'package:citygen_mobile/features/navigation/data/navigation_repository.dart';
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
  Future<List<RouteCandidate>> calculateRoutes({
    required double originLatitude,
    required double originLongitude,
    required PlaceSuggestion destination,
  }) async {
    return MockCity.routesTo(destination);
  }
}
