import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:google_maps_flutter/google_maps_flutter.dart';
import 'package:mapbox_maps_flutter/mapbox_maps_flutter.dart' hide Size;

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/features/map/application/location_controller.dart';
import 'package:citygen_mobile/features/map/application/map_config.dart';
import 'package:citygen_mobile/features/map/domain/civic_report_position.dart';
import 'package:citygen_mobile/features/map/domain/map_coordinate_mapper.dart';
import 'package:citygen_mobile/features/map/domain/map_report_cluster.dart';
import 'package:citygen_mobile/features/map/presentation/mapbox_map_canvas.dart';
import 'package:citygen_mobile/features/map/presentation/mock_map_canvas.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

final mapCameraControllerProvider =
    StateProvider<GoogleMapController?>((ref) => null);

class CityGenMapView extends ConsumerWidget {
  const CityGenMapView({
    super.key,
    required this.reports,
    required this.selectedReportId,
    required this.onReportTap,
    required this.showMarkers,
  });

  final List<CivicReport> reports;
  final String? selectedReportId;
  final ValueChanged<CivicReport> onReportTap;
  final bool showMarkers;

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final location = ref.watch(locationControllerProvider);

    if (MapConfig.useMapbox) {
      return MapboxMapCanvas(center: location.position);
    }

    if (MapConfig.useGoogleMaps) {
      return _GoogleCityGenMapView(
        reports: reports,
        selectedReportId: selectedReportId,
        onReportTap: onReportTap,
        showMarkers: showMarkers,
      );
    }

    return Stack(
      fit: StackFit.expand,
      children: [
        MockMapCanvas(
          child: _MockMarkerOverlay(
            reports: reports,
            selectedReportId: selectedReportId,
            onReportTap: onReportTap,
            showMarkers: showMarkers,
          ),
        ),
        Positioned(
          top: 0,
          left: 0,
          right: 0,
          child: SafeArea(
            child: Padding(
              padding: const EdgeInsets.all(CgSpacing.sm),
              child: Material(
                color: context.cgColors.surface.withValues(alpha: 0.92),
                borderRadius: BorderRadius.circular(CgRadius.md),
                child: Padding(
                  padding: const EdgeInsets.symmetric(
                    horizontal: CgSpacing.sm,
                    vertical: CgSpacing.xs,
                  ),
                  child: Text(
                    'Preview map — pass MAPBOX_ACCESS_TOKEN for real street maps.',
                    style: Theme.of(context).textTheme.bodySmall,
                  ),
                ),
              ),
            ),
          ),
        ),
      ],
    );
  }
}

class _GoogleCityGenMapView extends ConsumerStatefulWidget {
  const _GoogleCityGenMapView({
    required this.reports,
    required this.selectedReportId,
    required this.onReportTap,
    required this.showMarkers,
  });

  final List<CivicReport> reports;
  final String? selectedReportId;
  final ValueChanged<CivicReport> onReportTap;
  final bool showMarkers;

  @override
  ConsumerState<_GoogleCityGenMapView> createState() =>
      _GoogleCityGenMapViewState();
}

class _GoogleCityGenMapViewState extends ConsumerState<_GoogleCityGenMapView> {
  @override
  Widget build(BuildContext context) {
    final location = ref.watch(locationControllerProvider);
    final mapper = MapCoordinateMapper(center: location.position);
    final target = LatLng(
      location.position.latitude,
      location.position.longitude,
    );
    final clusters = widget.showMarkers
        ? MapReportClusterer.cluster(widget.reports)
        : const <MapReportCluster>[];

    final markers = <Marker>{
      if (location.hasFix)
        Marker(
          markerId: const MarkerId('citygen-user'),
          position: target,
          icon: BitmapDescriptor.defaultMarkerWithHue(
            BitmapDescriptor.hueAzure,
          ),
        ),
      for (final cluster in clusters)
        if (cluster.isCluster)
          Marker(
            markerId: MarkerId('cluster-${cluster.primary.id}'),
            position: LatLng(cluster.latitude, cluster.longitude),
            icon: BitmapDescriptor.defaultMarkerWithHue(
              BitmapDescriptor.hueOrange,
            ),
            infoWindow: InfoWindow(title: '${cluster.count} reports'),
            onTap: () => widget.onReportTap(cluster.primary),
          )
        else
          Marker(
            markerId: MarkerId(cluster.primary.id),
            position: LatLng(
              CivicReportPosition.resolve(
                cluster.primary,
                mapper: mapper,
              ).latitude,
              CivicReportPosition.resolve(
                cluster.primary,
                mapper: mapper,
              ).longitude,
            ),
            onTap: () => widget.onReportTap(cluster.primary),
          ),
    };

    return GoogleMap(
      initialCameraPosition: CameraPosition(
        target: target,
        zoom: MapConfig.defaultZoom,
      ),
      myLocationEnabled: location.hasFix,
      myLocationButtonEnabled: false,
      zoomControlsEnabled: false,
      compassEnabled: false,
      mapToolbarEnabled: false,
      markers: markers,
      onMapCreated: (controller) {
        ref.read(mapCameraControllerProvider.notifier).state = controller;
      },
    );
  }
}

class _MockMarkerOverlay extends ConsumerWidget {
  const _MockMarkerOverlay({
    required this.reports,
    required this.selectedReportId,
    required this.onReportTap,
    required this.showMarkers,
  });

  final List<CivicReport> reports;
  final String? selectedReportId;
  final ValueChanged<CivicReport> onReportTap;
  final bool showMarkers;

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    if (!showMarkers) return const SizedBox.expand();

    final location = ref.watch(locationControllerProvider);
    final mapper = MapCoordinateMapper(center: location.position);
    final colors = context.cgColors;
    final clusters = MapReportClusterer.cluster(reports);

    return LayoutBuilder(
      builder: (context, constraints) {
        final size = Size(constraints.maxWidth, constraints.maxHeight);
        return Stack(
          children: [
            for (final cluster in clusters)
              Positioned(
                left: _mapPoint(size, cluster, mapper).dx -
                    (cluster.isCluster ? 18 : 24),
                top: _mapPoint(size, cluster, mapper).dy -
                    (cluster.isCluster ? 18 : 24),
                child: cluster.isCluster
                    ? Semantics(
                        button: true,
                        label: '${cluster.count} nearby reports',
                        child: GestureDetector(
                          onTap: () => onReportTap(cluster.primary),
                          child: _ClusterBadge(
                            count: cluster.count,
                            color: colors.primary,
                          ),
                        ),
                      )
                    : Semantics(
                        button: true,
                        label:
                            '${cluster.primary.categoryName}, ${cluster.primary.severity.name} severity, ${cluster.primary.distanceLabel}',
                        child: GestureDetector(
                          onTap: () => onReportTap(cluster.primary),
                          child: ReportMarker(
                            iconKey: cluster.primary.iconKey,
                            severity: cluster.primary.severity,
                            status: cluster.primary.status,
                            selected: selectedReportId == cluster.primary.id,
                          ),
                        ),
                      ),
              ),
            if (location.hasFix)
              Positioned(
                left: mapPoint(size, 0.5, 0.5).dx - 10,
                top: mapPoint(size, 0.5, 0.5).dy - 10,
                child: Semantics(
                  label: 'Your location',
                  child: Container(
                    width: 20,
                    height: 20,
                    decoration: BoxDecoration(
                      color: colors.information,
                      shape: BoxShape.circle,
                      border: Border.all(
                        color: colors.surfaceElevated,
                        width: 3,
                      ),
                    ),
                  ),
                ),
              ),
          ],
        );
      },
    );
  }

  Offset _mapPoint(
    Size size,
    MapReportCluster cluster,
    MapCoordinateMapper mapper,
  ) {
    if (cluster.isCluster) {
      final normLat = 0.5 +
          ((cluster.latitude - mapper.center.latitude) /
              MapCoordinateMapper.spanDegrees);
      final normLng = 0.5 +
          ((cluster.longitude - mapper.center.longitude) /
              MapCoordinateMapper.spanDegrees);
      return mapPoint(size, normLat, normLng);
    }

    final (lat, lng) = CivicReportPosition.normalized(
      cluster.primary,
      mapper: mapper,
    );
    return mapPoint(size, lat, lng);
  }
}

class _ClusterBadge extends StatelessWidget {
  const _ClusterBadge({required this.count, required this.color});

  final int count;
  final Color color;

  @override
  Widget build(BuildContext context) {
    return Container(
      width: 36,
      height: 36,
      alignment: Alignment.center,
      decoration: BoxDecoration(
        color: color,
        shape: BoxShape.circle,
        border: Border.all(color: Colors.white, width: 2),
      ),
      child: Text(
        '$count',
        style: Theme.of(context).textTheme.labelLarge?.copyWith(
          color: Colors.white,
          fontWeight: FontWeight.w700,
        ),
      ),
    );
  }
}

Future<void> recenterMapOnUser(WidgetRef ref) async {
  final location = ref.read(locationControllerProvider);
  if (!location.hasFix) return;

  final mapboxMap = ref.read(mapboxMapControllerProvider);
  if (mapboxMap != null) {
    await mapboxMap.setCamera(
      CameraOptions(
        center: Point(
          coordinates: Position(
            location.position.longitude,
            location.position.latitude,
          ),
        ),
        zoom: MapConfig.defaultZoom,
      ),
    );
    return;
  }

  final controller = ref.read(mapCameraControllerProvider);
  if (controller == null) return;

  await controller.animateCamera(
    CameraUpdate.newCameraPosition(
      CameraPosition(
        target: LatLng(
          location.position.latitude,
          location.position.longitude,
        ),
        zoom: MapConfig.defaultZoom,
      ),
    ),
  );
}
