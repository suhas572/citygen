import 'package:citygen_mobile/shared/mock/models.dart';

class ActiveNavigationState {
  const ActiveNavigationState({
    required this.destination,
    required this.route,
    required this.serverSessionUuid,
    this.warningShown = false,
  });

  final PlaceSuggestion destination;
  final RouteCandidate route;
  final String serverSessionUuid;
  final bool warningShown;

  ActiveNavigationState copyWith({bool? warningShown}) {
    return ActiveNavigationState(
      destination: destination,
      route: route,
      serverSessionUuid: serverSessionUuid,
      warningShown: warningShown ?? this.warningShown,
    );
  }
}
