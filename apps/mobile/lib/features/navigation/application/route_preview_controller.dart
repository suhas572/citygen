import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/features/map/application/location_controller.dart';
import 'package:citygen_mobile/features/navigation/application/navigation_repository_provider.dart';
import 'package:citygen_mobile/features/navigation/domain/route_calculation_result.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

final routePreviewProvider =
    FutureProvider.family<RouteCalculationResult, PlaceSuggestion>(
  (ref, destination) async {
    final position = ref.watch(locationControllerProvider).position;
    final repository = ref.read(navigationRepositoryProvider);

    return repository.calculateRoutes(
      originLatitude: position.latitude,
      originLongitude: position.longitude,
      destination: destination,
    );
  },
);
