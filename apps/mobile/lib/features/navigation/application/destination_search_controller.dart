import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/features/map/application/location_controller.dart';
import 'package:citygen_mobile/features/navigation/application/navigation_repository_provider.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

class DestinationSearchState {
  const DestinationSearchState({
    this.query = '',
    this.suggested = const [],
    this.results = const [],
    this.isSearching = false,
  });

  final String query;
  final List<PlaceSuggestion> suggested;
  final List<PlaceSuggestion> results;
  final bool isSearching;

  List<PlaceSuggestion> visiblePlaces(String query, List<PlaceSuggestion> recent) {
    if (query.isEmpty) {
      return suggested;
    }

    return results;
  }

  DestinationSearchState copyWith({
    String? query,
    List<PlaceSuggestion>? suggested,
    List<PlaceSuggestion>? results,
    bool? isSearching,
  }) {
    return DestinationSearchState(
      query: query ?? this.query,
      suggested: suggested ?? this.suggested,
      results: results ?? this.results,
      isSearching: isSearching ?? this.isSearching,
    );
  }
}

class DestinationSearchController extends Notifier<DestinationSearchState> {
  @override
  DestinationSearchState build() {
    Future.microtask(_loadSuggested);
    return const DestinationSearchState();
  }

  Future<void> _loadSuggested() async {
    final repository = ref.read(navigationRepositoryProvider);
    final suggested = await repository.fetchSuggestedPlaces();
    state = state.copyWith(suggested: suggested);
  }

  Future<void> updateQuery(String query) async {
    state = state.copyWith(query: query, isSearching: query.isNotEmpty);

    if (query.isEmpty) {
      state = state.copyWith(results: const [], isSearching: false);
      return;
    }

    final position = ref.read(locationControllerProvider).position;
    final repository = ref.read(navigationRepositoryProvider);
    final results = await repository.searchPlaces(
      query: query,
      latitude: position.latitude,
      longitude: position.longitude,
    );

    state = state.copyWith(results: results, isSearching: false);
  }
}

final destinationSearchControllerProvider =
    NotifierProvider<DestinationSearchController, DestinationSearchState>(
      DestinationSearchController.new,
    );
