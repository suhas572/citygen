import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:mapbox_maps_flutter/mapbox_maps_flutter.dart';

import 'package:citygen_mobile/core/location/user_position.dart';
import 'package:citygen_mobile/features/map/application/map_config.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

final mapboxMapControllerProvider = StateProvider<MapboxMap?>((ref) => null);

class MapboxMapCanvas extends ConsumerStatefulWidget {
  const MapboxMapCanvas({
    super.key,
    required this.center,
    this.routePolyline = const [],
    this.routeColor,
    this.destination,
  });

  final UserPosition center;
  final List<GeoPoint> routePolyline;
  final Color? routeColor;
  final GeoPoint? destination;

  @override
  ConsumerState<MapboxMapCanvas> createState() => _MapboxMapCanvasState();
}

class _MapboxMapCanvasState extends ConsumerState<MapboxMapCanvas> {
  MapboxMap? _mapboxMap;
  PolylineAnnotationManager? _polylineManager;
  PointAnnotationManager? _pointManager;

  @override
  void didUpdateWidget(covariant MapboxMapCanvas oldWidget) {
    super.didUpdateWidget(oldWidget);
    if (oldWidget.center != widget.center ||
        oldWidget.routePolyline != widget.routePolyline ||
        oldWidget.destination != widget.destination) {
      _syncAnnotations();
      _recenterCamera();
    }
  }

  Future<void> _onMapCreated(MapboxMap mapboxMap) async {
    _mapboxMap = mapboxMap;
    ref.read(mapboxMapControllerProvider.notifier).state = mapboxMap;
    _polylineManager = await mapboxMap.annotations.createPolylineAnnotationManager();
    _pointManager = await mapboxMap.annotations.createPointAnnotationManager();
    await mapboxMap.location.updateSettings(
      LocationComponentSettings(enabled: true),
    );
    await _syncAnnotations();
  }

  Future<void> _recenterCamera() async {
    final mapboxMap = _mapboxMap;
    if (mapboxMap == null) return;

    await mapboxMap.setCamera(
      CameraOptions(
        center: Point(
          coordinates: Position(
            widget.center.longitude,
            widget.center.latitude,
          ),
        ),
        zoom: MapConfig.defaultZoom,
      ),
    );
  }

  Future<void> _syncAnnotations() async {
    final polylineManager = _polylineManager;
    final pointManager = _pointManager;
    if (polylineManager == null || pointManager == null) return;

    await polylineManager.deleteAll();
    await pointManager.deleteAll();

    if (widget.routePolyline.length >= 2) {
      final coordinates = widget.routePolyline
          .map((point) => Position(point.longitude, point.latitude))
          .toList(growable: false);

      await polylineManager.create(
        PolylineAnnotationOptions(
          geometry: LineString(coordinates: coordinates),
          lineColor: (widget.routeColor ?? const Color(0xFF2563EB)).toARGB32(),
          lineWidth: 6,
          lineJoin: LineJoin.ROUND,
        ),
      );
    }

    final destination = widget.destination;
    if (destination != null) {
      await pointManager.create(
        PointAnnotationOptions(
          geometry: Point(
            coordinates: Position(
              destination.longitude,
              destination.latitude,
            ),
          ),
        ),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return MapWidget(
      key: ValueKey(
        'mapbox-${widget.center.latitude}-${widget.center.longitude}',
      ),
      viewport: CameraViewportState(
        center: Point(
          coordinates: Position(
            widget.center.longitude,
            widget.center.latitude,
          ),
        ),
        zoom: MapConfig.defaultZoom,
      ),
      onMapCreated: _onMapCreated,
    );
  }
}
