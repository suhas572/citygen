import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/features/map/presentation/mock_map_canvas.dart';
import 'package:citygen_mobile/shared/mock/providers.dart';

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
      final session = ref.read(navigationSessionProvider);
      if (session != null &&
          !session.route.isSafer &&
          session.route.hazardCount > 0) {
        setState(() => _showHazardWarning = true);
      }
    });
  }

  @override
  Widget build(BuildContext context) {
    final session = ref.watch(navigationSessionProvider);
    final colors = context.cgColors;

    if (session == null) {
      return Scaffold(
        appBar: AppBar(title: const Text('Navigation')),
        body: ErrorState(
          title: 'No active route',
          message: 'Choose a destination to start navigating.',
          onRetry: () => context.go('/search'),
        ),
      );
    }

    return Scaffold(
      body: Stack(
        children: [
          Positioned.fill(
            child: MockMapCanvas(
              child: CustomPaint(
                painter: _NavRoutePainter(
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
                    instruction: 'Continue on Lake Road',
                    distanceLabel: '600 m',
                    etaLabel: '${session.route.durationMinutes} min',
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
                        title: const Text('Pothole ahead'),
                        subtitle: const Text('Reported 600 m ahead'),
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
                  if (_showReroute) ...[
                    const SizedBox(height: CgSpacing.sm),
                    SaferRouteCard(
                      hazardsAvoided: session.route.hazardCount,
                      extraMinutes: 2,
                      onUseSafer: () {
                        setState(() => _showReroute = false);
                        ScaffoldMessenger.of(context).showSnackBar(
                          const SnackBar(
                            content: Text('Rerouted to safer path'),
                          ),
                        );
                      },
                      onKeepFastest: () => setState(() => _showReroute = false),
                    ),
                  ],
                  const Spacer(),
                  Row(
                    children: [
                      Expanded(
                        child: SecondaryButton(
                          label: 'Exit',
                          onPressed: () {
                            ref.read(navigationSessionProvider.notifier).state =
                                null;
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
  _NavRoutePainter({required this.color});

  final Color color;

  @override
  void paint(Canvas canvas, Size size) {
    final path = Path()
      ..moveTo(size.width * 0.5, size.height * 0.75)
      ..quadraticBezierTo(
        size.width * 0.55,
        size.height * 0.5,
        size.width * 0.7,
        size.height * 0.3,
      );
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
      oldDelegate.color != color;
}
