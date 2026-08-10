import 'package:dio/dio.dart';

import 'package:citygen_mobile/shared/mock/mock_city.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

class NavigationRepository {
  NavigationRepository(this._dio);

  final Dio _dio;

  Future<List<PlaceSuggestion>> searchPlaces({
    required String query,
    double? latitude,
    double? longitude,
  }) async {
    try {
      final response = await _dio.post<Map<String, dynamic>>(
        '/navigation/places/search',
        data: {
          'query': query,
          if (latitude != null) 'latitude': latitude,
          if (longitude != null) 'longitude': longitude,
        },
      );

      return _parsePlaces(response.data);
    } catch (_) {
      return _fallbackSearch(query);
    }
  }

  Future<List<PlaceSuggestion>> fetchSuggestedPlaces() async {
    try {
      final response = await _dio.get<Map<String, dynamic>>(
        '/navigation/places/suggested',
      );

      return _parsePlaces(response.data);
    } catch (_) {
      return List.unmodifiable(MockCity.places);
    }
  }

  List<PlaceSuggestion> _parsePlaces(Map<String, dynamic>? payload) {
    final data = payload?['data'] as Map<String, dynamic>? ?? payload;
    final items = (data?['places'] as List<dynamic>? ?? [])
        .cast<Map<String, dynamic>>();

    return items.map(PlaceSuggestion.fromJson).toList(growable: false);
  }

  List<PlaceSuggestion> _fallbackSearch(String query) {
    final needle = query.trim().toLowerCase();
    if (needle.isEmpty) {
      return List.unmodifiable(MockCity.places);
    }

    return MockCity.places
        .where((place) => place.name.toLowerCase().contains(needle))
        .toList(growable: false);
  }
}
