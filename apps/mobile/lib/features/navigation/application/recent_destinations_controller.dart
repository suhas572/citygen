import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/storage/recent_destinations_storage.dart';
import 'package:citygen_mobile/shared/mock/mock_city.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

final recentDestinationsStorageProvider = Provider<RecentDestinationsStorage>(
  (ref) => RecentDestinationsStorage(),
);

class RecentDestinationsController extends AsyncNotifier<List<PlaceSuggestion>> {
  @override
  Future<List<PlaceSuggestion>> build() async {
    final stored = await ref.read(recentDestinationsStorageProvider).read();
    if (stored.isNotEmpty) {
      return stored;
    }

    return List.unmodifiable(MockCity.recentDestinations);
  }

  Future<void> remember(PlaceSuggestion place) async {
    await ref.read(recentDestinationsStorageProvider).remember(place);
    state = AsyncData(await ref.read(recentDestinationsStorageProvider).read());
  }
}

final recentDestinationsControllerProvider =
    AsyncNotifierProvider<RecentDestinationsController, List<PlaceSuggestion>>(
      RecentDestinationsController.new,
    );
