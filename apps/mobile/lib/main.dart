import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:mapbox_maps_flutter/mapbox_maps_flutter.dart';

import 'package:citygen_mobile/app/app.dart';
import 'package:citygen_mobile/features/map/application/map_config.dart';

void main() {
  WidgetsFlutterBinding.ensureInitialized();

  if (MapConfig.useMapbox) {
    MapboxOptions.setAccessToken(MapConfig.mapboxAccessToken);
  }

  runApp(const ProviderScope(child: CityGenApp()));
}
