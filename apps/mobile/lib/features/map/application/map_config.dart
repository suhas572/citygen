enum MapProvider { mapbox, google, mock }

class MapConfig {
  const MapConfig._();

  /// Run with real maps:
  /// `flutter run --dart-define=MAPBOX_ACCESS_TOKEN=pk.xxx`
  /// Optional Google fallback: `--dart-define=GOOGLE_MAPS_API_KEY=xxx`
  static const mapboxAccessToken = String.fromEnvironment('MAPBOX_ACCESS_TOKEN');
  static const googleMapsApiKey = String.fromEnvironment('GOOGLE_MAPS_API_KEY');

  static bool get hasMapboxToken => mapboxAccessToken.isNotEmpty;
  static bool get hasGoogleMapsKey => googleMapsApiKey.isNotEmpty;

  static MapProvider get mapProvider {
    if (hasMapboxToken) {
      return MapProvider.mapbox;
    }
    if (hasGoogleMapsKey) {
      return MapProvider.google;
    }
    return MapProvider.mock;
  }

  static bool get useMapbox => mapProvider == MapProvider.mapbox;
  static bool get useGoogleMaps => mapProvider == MapProvider.google;

  static const defaultZoom = 14.5;
}
