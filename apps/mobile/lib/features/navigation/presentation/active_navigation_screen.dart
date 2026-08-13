import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/features/map/presentation/navigation_map_canvas.dart';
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

    final progress = navigation.progress!;

    return Scaffold(
      body: Stack(
        children: [
          Positioned.fill(
            child: NavigationMapCanvas(
              route: session.route,
              routeColor: session.route.isSafer
                  ? colors.saferRoute
                  : colors.navigationRoute,
              destination: GeoPoint(
                latitude: session.destination.lat,
                longitude: session.destination.lng,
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
                  if (session.route.steps.length > 1) ...[
                    const SizedBox(height: CgSpacing.sm),
                    _UpcomingTurnsPanel(
                      steps: session.route.steps,
                      currentInstruction: progress.instruction,
                    ),
                  ],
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

class _UpcomingTurnsPanel extends StatelessWidget {
  const _UpcomingTurnsPanel({
    required this.steps,
    required this.currentInstruction,
  });

  final List<NavigationStep> steps;
  final String currentInstruction;

  @override
  Widget build(BuildContext context) {
    final currentIndex = steps.indexWhere(
      (step) => step.instruction == currentInstruction,
    );
    final startIndex = currentIndex >= 0 ? currentIndex + 1 : 1;
    final upcoming = steps.skip(startIndex).take(3).toList();

    if (upcoming.isEmpty) {
      return const SizedBox.shrink();
    }

    final colors = context.cgColors;

    return Container(
      padding: const EdgeInsets.all(CgSpacing.md),
      decoration: BoxDecoration(
        color: colors.surfaceElevated.withValues(alpha: 0.94),
        borderRadius: BorderRadius.circular(CgRadius.lg),
        border: Border.all(color: colors.borderSubtle),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text('Then', style: Theme.of(context).textTheme.titleSmall),
          const SizedBox(height: CgSpacing.xs),
          for (final step in upcoming) ...[
            Row(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Icon(
                  Icons.subdirectory_arrow_right,
                  size: 18,
                  color: colors.textSecondary,
                ),
                const SizedBox(width: CgSpacing.xs),
                Expanded(
                  child: Text(
                    step.instruction,
                    style: Theme.of(context).textTheme.bodyMedium,
                  ),
                ),
              ],
            ),
            const SizedBox(height: CgSpacing.xs),
          ],
        ],
      ),
    );
  }
}
