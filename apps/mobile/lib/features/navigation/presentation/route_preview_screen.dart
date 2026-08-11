import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/features/map/application/location_controller.dart';
import 'package:citygen_mobile/features/map/presentation/mock_map_canvas.dart';
import 'package:citygen_mobile/features/navigation/application/route_preview_controller.dart';
import 'package:citygen_mobile/shared/mock/models.dart';
import 'package:citygen_mobile/features/navigation/application/active_navigation_controller.dart';

class RoutePreviewScreen extends ConsumerStatefulWidget {
  const RoutePreviewScreen({super.key, required this.destination});

  final PlaceSuggestion destination;

  @override
  ConsumerState<RoutePreviewScreen> createState() => _RoutePreviewScreenState();
}

class _RoutePreviewScreenState extends ConsumerState<RoutePreviewScreen> {
  RouteCandidate? _selected;
  bool _offerSafer = true;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    final routesAsync = ref.watch(routePreviewProvider(widget.destination));
    final center = ref.watch(locationControllerProvider).position;

    return Scaffold(
      appBar: AppBar(title: Text(widget.destination.name)),
      body: routesAsync.when(
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (error, _) => EmptyState(
          title: 'Could not load routes',
          message: 'Check your connection and try again.',
          icon: Icons.route_outlined,
          actionLabel: 'Back',
          onAction: () => context.pop(),
        ),
        data: (result) {
          final routes = result.routes;
          if (routes.isEmpty) {
            return const EmptyState(
              title: 'No routes found',
              message: 'Try another destination.',
              icon: Icons.route_outlined,
            );
          }

          _selected ??= routes.firstWhere(
            (route) => !route.isSafer,
            orElse: () => routes.first,
          );

          final selected = _selected!;
          final safer = routes.where((route) => route.isSafer).firstOrNull;
          final meaningfulSafer = safer != null &&
              safer.hazardCount < selected.hazardCount &&
              (safer.durationMinutes - selected.durationMinutes) <= 10;
          final polyline = selected.displayPolyline(center);

          return Stack(
            children: [
              Positioned.fill(
                child: MockMapCanvas(
                  child: CustomPaint(
                    painter: _RoutePainter(
                      polyline: polyline,
                      color: selected.isSafer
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
                        if (_offerSafer && meaningfulSafer && !selected.isSafer)
                          SaferRouteCard(
                            hazardsAvoided:
                                selected.hazardCount - safer.hazardCount,
                            extraMinutes:
                                safer.durationMinutes - selected.durationMinutes,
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
                                  '${selected.durationMinutes} min · ${selected.distanceKm.toStringAsFixed(1)} km',
                                  style:
                                      Theme.of(context).textTheme.headlineMedium,
                                ),
                                Text(
                                  selected.hazardCount == 0
                                      ? 'No serious hazards on this route'
                                      : '${selected.hazardCount} hazards on route',
                                  style: Theme.of(context)
                                      .textTheme
                                      .bodyMedium
                                      ?.copyWith(color: colors.textSecondary),
                                ),
                                const SizedBox(height: CgSpacing.md),
                                PrimaryButton(
                                  label: 'Start',
                                  onPressed: () async {
                                    await ref
                                        .read(
                                          activeNavigationControllerProvider
                                              .notifier,
                                        )
                                        .start(
                                          destination: widget.destination,
                                          route: selected,
                                        );
                                    if (!context.mounted) return;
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
          );
        },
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
