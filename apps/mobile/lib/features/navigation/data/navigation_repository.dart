import 'package:dio/dio.dart';

import 'package:citygen_mobile/features/navigation/domain/hazard_ahead.dart';
import 'package:citygen_mobile/features/navigation/domain/route_calculation_result.dart';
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

  Future<RouteCalculationResult> calculateRoutes({
    required double originLatitude,
    required double originLongitude,
    required PlaceSuggestion destination,
  }) async {
    try {
      final response = await _dio.post<Map<String, dynamic>>(
        '/navigation/routes',
        data: {
          'origin_latitude': originLatitude,
          'origin_longitude': originLongitude,
          'destination_latitude': destination.lat,
          'destination_longitude': destination.lng,
          'destination_id': destination.id,
          'destination_name': destination.name,
        },
      );

      final data = response.data?['data'] as Map<String, dynamic>? ?? {};
      final routes = (data['routes'] as List<dynamic>? ?? [])
          .cast<Map<String, dynamic>>();

      return RouteCalculationResult(
        routes: routes.map(RouteCandidate.fromJson).toList(growable: false),
        recommendedRouteId: data['recommended_route_id'] as String?,
      );
    } catch (_) {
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
  }

  Future<String> startNavigationSession({
    required PlaceSuggestion destination,
    required RouteCandidate route,
  }) async {
    final response = await _dio.post<Map<String, dynamic>>(
      '/navigation/sessions',
      data: {
        'destination_name': destination.name,
        'destination_latitude': destination.lat,
        'destination_longitude': destination.lng,
        'route_id': route.id,
        'route_label': route.label,
        'duration_minutes': route.durationMinutes,
        'distance_km': route.distanceKm,
      },
    );

    final data = response.data?['data'] as Map<String, dynamic>? ?? {};

    return data['uuid'] as String;
  }

  Future<void> endNavigationSession({
    required String sessionUuid,
    required String status,
  }) async {
    await _dio.patch<Map<String, dynamic>>(
      '/navigation/sessions/$sessionUuid',
      data: {'status': status},
    );
  }

  Future<List<HazardAhead>> fetchHazardsAhead({
    required double latitude,
    required double longitude,
    required List<GeoPoint> polyline,
  }) async {
    try {
      final response = await _dio.post<Map<String, dynamic>>(
        '/navigation/sessions/hazards-ahead',
        data: {
          'latitude': latitude,
          'longitude': longitude,
          'polyline': polyline
              .map(
                (point) => {
                  'latitude': point.latitude,
                  'longitude': point.longitude,
                },
              )
              .toList(),
        },
      );

      final data = response.data?['data'] as Map<String, dynamic>? ?? {};
      final hazards = (data['hazards'] as List<dynamic>? ?? [])
          .cast<Map<String, dynamic>>();

      return hazards.map(HazardAhead.fromJson).toList(growable: false);
    } catch (_) {
      return const [];
    }
  }
}
