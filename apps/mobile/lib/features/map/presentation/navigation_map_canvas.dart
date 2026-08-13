import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/features/map/application/location_controller.dart';
import 'package:citygen_mobile/features/map/application/map_config.dart';
import 'package:citygen_mobile/features/map/presentation/mapbox_map_canvas.dart';
import 'package:citygen_mobile/features/map/presentation/mock_map_canvas.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

class NavigationMapCanvas extends ConsumerWidget {
  const NavigationMapCanvas({
    super.key,
    required this.route,
    required this.routeColor,
    this.destination,
  });

  final RouteCandidate route;
  final Color routeColor;
  final GeoPoint? destination;

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final center = ref.watch(locationControllerProvider).position;

    if (MapConfig.useMapbox) {
      return MapboxMapCanvas(
        center: center,
        routePolyline: route.geoPolyline,
        routeColor: routeColor,
        destination: destination,
      );
    }

    final polyline = route.displayPolyline(center);

    return MockMapCanvas(
      child: CustomPaint(
        painter: _NavigationRoutePainter(
          polyline: polyline,
          color: routeColor,
        ),
        child: const SizedBox.expand(),
      ),
    );
  }
}

class _NavigationRoutePainter extends CustomPainter {
  _NavigationRoutePainter({required this.polyline, required this.color});

  final List<OffsetPoint> polyline;
  final Color color;

  @override
  void paint(Canvas canvas, Size size) {
    if (polyline.length < 2) return;

    final path = Path()
      ..moveTo(polyline.first.x * size.width, polyline.first.y * size.height);
    for (var index = 1; index < polyline.length; index++) {
      path.lineTo(
        polyline[index].x * size.width,
        polyline[index].y * size.height,
      );
    }

    canvas.drawPath(
      path,
      Paint()
        ..color = color
        ..strokeWidth = 6
        ..style = PaintingStyle.stroke
        ..strokeCap = StrokeCap.round,
    );
  }

  @override
  bool shouldRepaint(covariant _NavigationRoutePainter oldDelegate) =>
      oldDelegate.polyline != polyline || oldDelegate.color != color;
}
