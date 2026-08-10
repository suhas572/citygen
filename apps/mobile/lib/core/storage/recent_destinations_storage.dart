import 'dart:convert';

import 'package:flutter_secure_storage/flutter_secure_storage.dart';

import 'package:citygen_mobile/shared/mock/models.dart';

class RecentDestinationsStorage {
  RecentDestinationsStorage({FlutterSecureStorage? storage})
    : _storage = storage ?? const FlutterSecureStorage();

  static const _key = 'citygen_recent_destinations';
  static const maxItems = 5;

  final FlutterSecureStorage _storage;

  Future<List<PlaceSuggestion>> read() async {
    final raw = await _storage.read(key: _key);
    if (raw == null || raw.isEmpty) {
      return [];
    }

    final decoded = jsonDecode(raw) as List<dynamic>;
    return decoded
        .cast<Map<String, dynamic>>()
        .map(PlaceSuggestion.fromJson)
        .toList(growable: false);
  }

  Future<void> save(List<PlaceSuggestion> places) async {
    final payload = places.map((place) => place.toJson()).toList();
    await _storage.write(key: _key, value: jsonEncode(payload));
  }

  Future<void> remember(PlaceSuggestion place) async {
    final current = await read();
    final next = [
      place,
      for (final item in current)
        if (item.id != place.id) item,
    ].take(maxItems).toList(growable: false);

    await save(next);
  }
}
