class ApiConfig {
  const ApiConfig._();

  /// Override with `--dart-define=API_BASE_URL=http://host:port/api/v1`
  ///
  /// Simulator: `http://127.0.0.1:8080/api/v1`
  /// Physical iPhone (same Wi‑Fi): `http://<your-mac-lan-ip>:8080/api/v1`
  static const baseUrl = String.fromEnvironment(
    'API_BASE_URL',
    defaultValue: 'http://127.0.0.1:8080/api/v1',
  );
}
