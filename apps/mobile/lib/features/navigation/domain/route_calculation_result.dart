import 'package:citygen_mobile/shared/mock/models.dart';

class RouteCalculationResult {
  const RouteCalculationResult({
    required this.routes,
    this.recommendedRouteId,
  });

  final List<RouteCandidate> routes;
  final String? recommendedRouteId;
}
