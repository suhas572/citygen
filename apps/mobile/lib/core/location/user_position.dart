class UserPosition {
  const UserPosition({
    required this.latitude,
    required this.longitude,
    this.accuracyMeters,
  });

  final double latitude;
  final double longitude;
  final double? accuracyMeters;

  static const defaultLatitude = 37.7749;
  static const defaultLongitude = -122.4194;

  static const fallback = UserPosition(
    latitude: defaultLatitude,
    longitude: defaultLongitude,
    accuracyMeters: null,
  );
}

enum LocationAccessState {
  unknown,
  locating,
  ready,
  serviceDisabled,
  permissionDenied,
  permissionDeniedForever,
  error,
}

class LocationSnapshot {
  const LocationSnapshot({
    this.state = LocationAccessState.unknown,
    this.position = UserPosition.fallback,
    this.message,
  });

  final LocationAccessState state;
  final UserPosition position;
  final String? message;

  bool get hasFix => state == LocationAccessState.ready;

  LocationSnapshot copyWith({
    LocationAccessState? state,
    UserPosition? position,
    String? message,
  }) {
    return LocationSnapshot(
      state: state ?? this.state,
      position: position ?? this.position,
      message: message,
    );
  }
}
