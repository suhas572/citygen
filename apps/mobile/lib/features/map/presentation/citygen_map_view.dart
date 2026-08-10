import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:google_maps_flutter/google_maps_flutter.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/features/map/application/location_controller.dart';
import 'package:citygen_mobile/features/map/application/map_config.dart';
import 'package:citygen_mobile/features/map/domain/map_coordinate_mapper.dart';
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
    if (MapConfig.useGoogleMaps) {
      return _GoogleCityGenMapView(
        reports: reports,
        selectedReportId: selectedReportId,
        onReportTap: onReportTap,
        showMarkers: showMarkers,
      );
    }

    return MockMapCanvas(
      child: _MockMarkerOverlay(
        reports: reports,
        selectedReportId: selectedReportId,
        onReportTap: onReportTap,
        showMarkers: showMarkers,
      ),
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

    final markers = <Marker>{
      if (location.hasFix)
        Marker(
          markerId: const MarkerId('citygen-user'),
          position: target,
          icon: BitmapDescriptor.defaultMarkerWithHue(
            BitmapDescriptor.hueAzure,
          ),
        ),
      if (widget.showMarkers)
        for (final report in widget.reports)
          Marker(
            markerId: MarkerId(report.id),
            position: LatLng(
              mapper.fromNormalized(report.lat, report.lng).latitude,
              mapper.fromNormalized(report.lat, report.lng).longitude,
            ),
            onTap: () => widget.onReportTap(report),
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
    final colors = context.cgColors;

    return LayoutBuilder(
      builder: (context, constraints) {
        final size = Size(constraints.maxWidth, constraints.maxHeight);
        return Stack(
          children: [
            for (final report in reports)
              Positioned(
                left: mapPoint(size, report.lat, report.lng).dx - 24,
                top: mapPoint(size, report.lat, report.lng).dy - 24,
                child: Semantics(
                  button: true,
                  label:
                      '${report.categoryName}, ${report.severity.name} severity, ${report.distanceLabel}',
                  child: GestureDetector(
                    onTap: () => onReportTap(report),
                    child: ReportMarker(
                      iconKey: report.iconKey,
                      severity: report.severity,
                      status: report.status,
                      selected: selectedReportId == report.id,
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
}

Future<void> recenterMapOnUser(WidgetRef ref) async {
  final controller = ref.read(mapCameraControllerProvider);
  final location = ref.read(locationControllerProvider);

  if (controller == null || !location.hasFix) return;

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
