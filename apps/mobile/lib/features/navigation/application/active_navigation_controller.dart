import 'dart:async';

import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/location/location_service.dart';
import 'package:citygen_mobile/core/location/user_position.dart';
import 'package:citygen_mobile/features/map/application/location_controller.dart';
import 'package:citygen_mobile/features/navigation/application/navigation_repository_provider.dart';
import 'package:citygen_mobile/features/navigation/domain/active_navigation_state.dart';
import 'package:citygen_mobile/features/navigation/domain/navigation_progress.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

class ActiveNavigationUiState {
  const ActiveNavigationUiState({
    this.session,
    this.position,
    this.progress,
  });

  final ActiveNavigationState? session;
  final UserPosition? position;
  final NavigationProgress? progress;

  ActiveNavigationUiState copyWith({
    ActiveNavigationState? session,
    UserPosition? position,
    NavigationProgress? progress,
    bool clearSession = false,
  }) {
    return ActiveNavigationUiState(
      session: clearSession ? null : session ?? this.session,
      position: position ?? this.position,
      progress: progress ?? this.progress,
    );
  }
}

class ActiveNavigationController extends StateNotifier<ActiveNavigationUiState> {
  ActiveNavigationController(this._ref)
    : super(const ActiveNavigationUiState());

  final Ref _ref;
  final _calculator = const NavigationProgressCalculator();
  StreamSubscription<UserPosition>? _positionSubscription;

  Future<void> start({
    required PlaceSuggestion destination,
    required RouteCandidate route,
  }) async {
    final repository = _ref.read(navigationRepositoryProvider);
    final location = _ref.read(locationControllerProvider).position;

    String sessionUuid;
    try {
      sessionUuid = await repository.startNavigationSession(
        destination: destination,
        route: route,
      );
    } catch (_) {
      sessionUuid = 'local-${DateTime.now().millisecondsSinceEpoch}';
    }

    final session = ActiveNavigationState(
      destination: destination,
      route: route,
      serverSessionUuid: sessionUuid,
    );

    final progress = _calculator.compute(
      position: location,
      destination: destination,
      route: route,
    );

    state = ActiveNavigationUiState(
      session: session,
      position: location,
      progress: progress,
    );

    await _positionSubscription?.cancel();
    _positionSubscription = _ref
        .read(locationServiceProvider)
        .watchPosition()
        .listen(_onPositionUpdate);
  }

  void _onPositionUpdate(UserPosition position) {
    final session = state.session;
    if (session == null) {
      return;
    }

    state = state.copyWith(
      position: position,
      progress: _calculator.compute(
        position: position,
        destination: session.destination,
        route: session.route,
      ),
    );
  }

  void markWarningShown() {
    final session = state.session;
    if (session == null) {
      return;
    }

    state = state.copyWith(session: session.copyWith(warningShown: true));
  }

  Future<void> end({required bool completed}) async {
    final session = state.session;
    if (session != null && !session.serverSessionUuid.startsWith('local-')) {
      try {
        await _ref.read(navigationRepositoryProvider).endNavigationSession(
          sessionUuid: session.serverSessionUuid,
          status: completed ? 'completed' : 'cancelled',
        );
      } catch (_) {}
    }

    await _positionSubscription?.cancel();
    _positionSubscription = null;
    state = const ActiveNavigationUiState();
  }

  @override
  void dispose() {
    _positionSubscription?.cancel();
    super.dispose();
  }
}

final activeNavigationControllerProvider =
    StateNotifierProvider<ActiveNavigationController, ActiveNavigationUiState>(
      ActiveNavigationController.new,
    );
