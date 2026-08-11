import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/features/map/application/location_controller.dart';
import 'package:citygen_mobile/features/map/presentation/mock_map_canvas.dart';
import 'package:citygen_mobile/features/navigation/application/active_navigation_controller.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

class ActiveNavigationScreen extends ConsumerStatefulWidget {
  const ActiveNavigationScreen({super.key});

  @override
  ConsumerState<ActiveNavigationScreen> createState() =>
      _ActiveNavigationScreenState();
}

class _ActiveNavigationScreenState
    extends ConsumerState<ActiveNavigationScreen> {
  bool _showHazardWarning = false;
  bool _showReroute = false;

  @override
  void initState() {
    super.initState();
    Future<void>.delayed(const Duration(milliseconds: 900), () {
      if (!mounted) return;
      final navigation = ref.read(activeNavigationControllerProvider);
      final session = navigation.session;
      if (session != null &&
          !session.route.isSafer &&
          session.route.hazardCount > 0 &&
          !session.warningShown) {
        setState(() => _showHazardWarning = true);
        ref.read(activeNavigationControllerProvider.notifier).markWarningShown();
      }
    });
  }

  @override
  Widget build(BuildContext context) {
    final navigation = ref.watch(activeNavigationControllerProvider);
    final session = navigation.session;
    final colors = context.cgColors;
    final mapCenter = ref.watch(locationControllerProvider).position;

    if (session == null || navigation.progress == null) {
      return Scaffold(
        appBar: AppBar(title: const Text('Navigation')),
        body: ErrorState(
          title: 'No active route',
          message: 'Choose a destination to start navigating.',
          onRetry: () => context.go('/search'),
        ),
      );
    }

    final polyline = session.route.displayPolyline(mapCenter);
    final progress = navigation.progress!;

    return Scaffold(
      body: Stack(
        children: [
          Positioned.fill(
            child: MockMapCanvas(
              child: CustomPaint(
                painter: _NavRoutePainter(
                  polyline: polyline,
                  color: session.route.isSafer
                      ? colors.saferRoute
                      : colors.navigationRoute,
                ),
                child: const SizedBox.expand(),
              ),
            ),
          ),
          SafeArea(
            child: Padding(
              padding: const EdgeInsets.all(CgSpacing.md),
              child: Column(
                children: [
                  NavigationInstructionCard(
                    instruction: progress.instruction,
                    distanceLabel: progress.remainingLabel,
                    etaLabel: '${progress.etaMinutes} min',
                  ),
                  if (_showHazardWarning) ...[
                    const SizedBox(height: CgSpacing.sm),
                    Material(
                      color: colors.surfaceElevated,
                      elevation: 3,
                      borderRadius: BorderRadius.circular(CgRadius.md),
                      child: ListTile(
                        leading: Icon(
                          Icons.warning_amber_rounded,
                          color: colors.warning,
                        ),
                        title: const Text('Hazard ahead'),
                        subtitle: Text(
                          navigation.hazardsAhead.isNotEmpty
                              ? '${navigation.hazardsAhead.first.distanceAheadMeters} m ahead'
                              : '${session.route.hazardCount} reported on your route',
                        ),
                        trailing: IconButton(
                          tooltip: 'Dismiss',
                          icon: const Icon(Icons.close),
                          onPressed: () => setState(() {
                            _showHazardWarning = false;
                            _showReroute = !session.route.isSafer;
                          }),
                        ),
                      ),
                    ),
                  ],
                  if (_showReroute || navigation.showRerouteOffer) ...[
                    const SizedBox(height: CgSpacing.sm),
                    SaferRouteCard(
                      hazardsAvoided: navigation.hazardsAhead.isNotEmpty
                          ? navigation.hazardsAhead.length
                          : session.route.hazardCount,
                      extraMinutes: 2,
                      onUseSafer: () async {
                        await ref
                            .read(activeNavigationControllerProvider.notifier)
                            .rerouteToSafer();
                        if (!context.mounted) return;
                        setState(() => _showReroute = false);
                        ScaffoldMessenger.of(context).showSnackBar(
                          const SnackBar(
                            content: Text('Rerouted to safer path'),
                          ),
                        );
                      },
                      onKeepFastest: () {
                        ref
                            .read(activeNavigationControllerProvider.notifier)
                            .dismissRerouteOffer();
                        setState(() => _showReroute = false);
                      },
                    ),
                  ],
                  const Spacer(),
                  Row(
                    children: [
                      Expanded(
                        child: SecondaryButton(
                          label: 'Exit',
                          onPressed: () async {
                            await ref
                                .read(activeNavigationControllerProvider.notifier)
                                .end(completed: false);
                            if (!context.mounted) return;
                            context.go('/');
                          },
                        ),
                      ),
                    ],
                  ),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }
}

class _NavRoutePainter extends CustomPainter {
  _NavRoutePainter({required this.polyline, required this.color});

  final List<OffsetPoint> polyline;
  final Color color;

  @override
  void paint(Canvas canvas, Size size) {
    if (polyline.length < 2) {
      return;
    }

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
        ..strokeWidth = 7
        ..style = PaintingStyle.stroke
        ..strokeCap = StrokeCap.round,
    );
  }

  @override
  bool shouldRepaint(covariant _NavRoutePainter oldDelegate) =>
      oldDelegate.polyline != polyline || oldDelegate.color != color;
}
