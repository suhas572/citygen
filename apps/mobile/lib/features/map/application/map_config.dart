class MapConfig {
  const MapConfig._();

  /// Provide at build/run time:
  /// `--dart-define=GOOGLE_MAPS_API_KEY=your_key`
  static const googleMapsApiKey = String.fromEnvironment('GOOGLE_MAPS_API_KEY');

  static bool get useGoogleMaps => googleMapsApiKey.isNotEmpty;

  static const defaultZoom = 14.5;
}
