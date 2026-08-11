import 'dart:math' as math;

import 'package:citygen_mobile/core/location/user_position.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

class NavigationProgress {
  const NavigationProgress({
    required this.instruction,
    required this.remainingMeters,
    required this.etaMinutes,
    required this.progress,
  });

  final String instruction;
  final int remainingMeters;
  final int etaMinutes;
  final double progress;

  String get remainingLabel {
    if (remainingMeters < 1000) {
      return '$remainingMeters m';
    }

    return '${(remainingMeters / 1000).toStringAsFixed(1)} km';
  }
}

class NavigationProgressCalculator {
  const NavigationProgressCalculator();

  NavigationProgress compute({
    required UserPosition position,
    required PlaceSuggestion destination,
    required RouteCandidate route,
  }) {
    final remainingMeters = _remainingMeters(position, destination, route);
    final totalMeters = math.max(route.distanceKm * 1000, 1);
    final progress = (1 - (remainingMeters / totalMeters)).clamp(0.0, 1.0);
    final etaMinutes = math.max(
      1,
      (remainingMeters / 500).round(),
    );

    final instruction = remainingMeters <= 200
        ? 'Arriving at ${destination.name}'
        : 'Continue toward ${destination.name}';

    return NavigationProgress(
      instruction: instruction,
      remainingMeters: remainingMeters.round(),
      etaMinutes: etaMinutes,
      progress: progress,
    );
  }

  int _remainingMeters(
    UserPosition position,
    PlaceSuggestion destination,
    RouteCandidate route,
  ) {
    if (route.geoPolyline.length >= 2) {
      return _remainingAlongPolyline(position, route.geoPolyline, destination);
    }

    return _distanceMeters(
      position.latitude,
      position.longitude,
      destination.lat,
      destination.lng,
    ).round();
  }

  int _remainingAlongPolyline(
    UserPosition position,
    List<GeoPoint> polyline,
    PlaceSuggestion destination,
  ) {
    var closestIndex = 0;
    var closestDistance = double.infinity;

    for (var index = 0; index < polyline.length; index++) {
      final point = polyline[index];
      final distance = _distanceMeters(
        position.latitude,
        position.longitude,
        point.latitude,
        point.longitude,
      );

      if (distance < closestDistance) {
        closestDistance = distance;
        closestIndex = index;
      }
    }

    var remaining = _distanceMeters(
      position.latitude,
      position.longitude,
      destination.lat,
      destination.lng,
    );

    for (var index = closestIndex; index < polyline.length - 1; index++) {
      remaining = math.min(
        remaining,
        _distanceAlongPolylineFromIndex(position, polyline, index),
      );
    }

    return remaining.round();
  }

  double _distanceAlongPolylineFromIndex(
    UserPosition position,
    List<GeoPoint> polyline,
    int startIndex,
  ) {
    var total = _distanceMeters(
      position.latitude,
      position.longitude,
      polyline[startIndex].latitude,
      polyline[startIndex].longitude,
    );

    for (var index = startIndex; index < polyline.length - 1; index++) {
      total += _distanceMeters(
        polyline[index].latitude,
        polyline[index].longitude,
        polyline[index + 1].latitude,
        polyline[index + 1].longitude,
      );
    }

    return total;
  }

  double _distanceMeters(
    double lat1,
    double lng1,
    double lat2,
    double lng2,
  ) {
    const earthRadius = 6371000;
    final latFrom = lat1 * math.pi / 180;
    final latTo = lat2 * math.pi / 180;
    final latDelta = (lat2 - lat1) * math.pi / 180;
    final lngDelta = (lng2 - lng1) * math.pi / 180;

    final a = math.sin(latDelta / 2) * math.sin(latDelta / 2) +
        math.cos(latFrom) *
            math.cos(latTo) *
            math.sin(lngDelta / 2) *
            math.sin(lngDelta / 2);
    final c = 2 * math.atan2(math.sqrt(a), math.sqrt(1 - a));

    return earthRadius * c;
  }
}
