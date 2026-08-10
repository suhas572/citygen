import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/features/map/presentation/mock_map_canvas.dart';
import 'package:citygen_mobile/shared/mock/mock_city.dart';
import 'package:citygen_mobile/shared/mock/models.dart';
import 'package:citygen_mobile/shared/mock/providers.dart';

class RoutePreviewScreen extends ConsumerStatefulWidget {
  const RoutePreviewScreen({super.key, required this.destination});

  final PlaceSuggestion destination;

  @override
  ConsumerState<RoutePreviewScreen> createState() => _RoutePreviewScreenState();
}

class _RoutePreviewScreenState extends ConsumerState<RoutePreviewScreen> {
  late List<RouteCandidate> _routes;
  late RouteCandidate _selected;
  bool _offerSafer = true;

  @override
  void initState() {
    super.initState();
    _routes = MockCity.routesTo(widget.destination);
    _selected = _routes.firstWhere(
      (r) => !r.isSafer,
      orElse: () => _routes.first,
    );
  }

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    final safer = _routes.where((r) => r.isSafer).firstOrNull;
    final meaningfulSafer =
        safer != null &&
        safer.hazardCount < _selected.hazardCount &&
        (safer.durationMinutes - _selected.durationMinutes) <= 10;

    return Scaffold(
      appBar: AppBar(title: Text(widget.destination.name)),
      body: Stack(
        children: [
          Positioned.fill(
            child: MockMapCanvas(
              child: CustomPaint(
                painter: _RoutePainter(
                  polyline: _selected.polyline,
                  color: _selected.isSafer
                      ? colors.saferRoute
                      : colors.navigationRoute,
                ),
                child: const SizedBox.expand(),
              ),
            ),
          ),
          Align(
            alignment: Alignment.bottomCenter,
            child: SafeArea(
              child: Padding(
                padding: const EdgeInsets.all(CgSpacing.md),
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    if (_offerSafer && meaningfulSafer && !_selected.isSafer)
                      SaferRouteCard(
                        hazardsAvoided:
                            _selected.hazardCount - safer.hazardCount,
                        extraMinutes:
                            safer.durationMinutes - _selected.durationMinutes,
                        onUseSafer: () => setState(() {
                          _selected = safer;
                          _offerSafer = false;
                        }),
                        onKeepFastest: () =>
                            setState(() => _offerSafer = false),
                      )
                    else
                      Container(
                        width: double.infinity,
                        padding: const EdgeInsets.all(CgSpacing.md),
                        decoration: BoxDecoration(
                          color: colors.surfaceElevated,
                          borderRadius: BorderRadius.circular(CgRadius.lg),
                          border: Border.all(color: colors.borderSubtle),
                        ),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(
                              '${_selected.durationMinutes} min · ${_selected.distanceKm.toStringAsFixed(1)} km',
                              style: Theme.of(context).textTheme.headlineMedium,
                            ),
                            Text(
                              _selected.hazardCount == 0
                                  ? 'No serious hazards on this route'
                                  : '${_selected.hazardCount} hazards on route',
                              style: Theme.of(context).textTheme.bodyMedium
                                  ?.copyWith(color: colors.textSecondary),
                            ),
                            const SizedBox(height: CgSpacing.md),
                            PrimaryButton(
                              label: 'Start',
                              onPressed: () {
                                ref
                                    .read(navigationSessionProvider.notifier)
                                    .state = NavigationSession(
                                  destination: widget.destination,
                                  route: _selected,
                                );
                                context.push('/navigation');
                              },
                            ),
                          ],
                        ),
                      ),
                  ],
                ),
              ),
            ),
          ),
        ],
      ),
    );
  }
}

extension<T> on Iterable<T> {
  T? get firstOrNull {
    final iterator = this.iterator;
    if (iterator.moveNext()) return iterator.current;
    return null;
  }
}

class _RoutePainter extends CustomPainter {
  _RoutePainter({required this.polyline, required this.color});

  final List<OffsetPoint> polyline;
  final Color color;

  @override
  void paint(Canvas canvas, Size size) {
    if (polyline.length < 2) return;
    final path = Path()
      ..moveTo(polyline.first.x * size.width, polyline.first.y * size.height);
    for (var i = 1; i < polyline.length; i++) {
      path.lineTo(polyline[i].x * size.width, polyline[i].y * size.height);
    }
    final paint = Paint()
      ..color = color
      ..strokeWidth = 6
      ..style = PaintingStyle.stroke
      ..strokeCap = StrokeCap.round;
    canvas.drawPath(path, paint);
  }

  @override
  bool shouldRepaint(covariant _RoutePainter oldDelegate) =>
      oldDelegate.polyline != polyline || oldDelegate.color != color;
}
