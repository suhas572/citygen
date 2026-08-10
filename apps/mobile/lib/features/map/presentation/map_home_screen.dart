import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

import 'package:citygen_mobile/core/accessibility/motion.dart';
import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/features/map/presentation/mock_map_canvas.dart';
import 'package:citygen_mobile/features/map/presentation/report_preview_sheet.dart';
import 'package:citygen_mobile/features/onboarding/welcome_sheet.dart';
import 'package:citygen_mobile/shared/mock/models.dart';
import 'package:citygen_mobile/shared/mock/providers.dart';

class MapHomeScreen extends ConsumerStatefulWidget {
  const MapHomeScreen({super.key});

  @override
  ConsumerState<MapHomeScreen> createState() => _MapHomeScreenState();
}

class _MapHomeScreenState extends ConsumerState<MapHomeScreen> {
  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      if (mounted) showWelcomeIfNeeded(context, ref);
    });
  }

  @override
  Widget build(BuildContext context) {
    final reports = ref.watch(reportsProvider);
    final ui = ref.watch(mapUiStateProvider);
    final colors = context.cgColors;
    final xp = ref.watch(lastXpToastProvider);
    final showMarkers = ui != MapUiState.empty && reports.isNotEmpty;

    return Scaffold(
      body: Stack(
        children: [
          Positioned.fill(
            child: MockMapCanvas(
              child: LayoutBuilder(
                builder: (context, constraints) {
                  if (!showMarkers) return const SizedBox.expand();
                  final size = Size(
                    constraints.maxWidth,
                    constraints.maxHeight,
                  );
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
                              onTap: () => _openPreview(report),
                              child: ReportMarker(
                                iconKey: report.iconKey,
                                severity: report.severity,
                                status: report.status,
                                selected:
                                    ref.watch(selectedReportIdProvider) ==
                                    report.id,
                              ),
                            ),
                          ),
                        ),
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
              ),
            ),
          ),
          SafeArea(
            child: Padding(
              padding: const EdgeInsets.fromLTRB(
                CgSpacing.md,
                CgSpacing.sm,
                CgSpacing.md,
                0,
              ),
              child: Column(
                children: [
                  CgSearchBar(
                    readOnly: true,
                    onTap: () => context.push('/search'),
                  ),
                  if (ui != MapUiState.normal) ...[
                    const SizedBox(height: CgSpacing.sm),
                    _MapBanner(
                      state: ui,
                      onRetry: () {
                        ref.read(mapUiStateProvider.notifier).state =
                            MapUiState.loading;
                        Future<void>.delayed(
                          cgDuration(
                            context,
                            const Duration(milliseconds: 600),
                          ),
                          () {
                            if (mounted) {
                              ref.read(mapUiStateProvider.notifier).state =
                                  MapUiState.normal;
                            }
                          },
                        );
                      },
                      onEnableLocation: () {
                        ref.read(mapUiStateProvider.notifier).state =
                            MapUiState.locating;
                        Future<void>.delayed(
                          cgDuration(
                            context,
                            const Duration(milliseconds: 700),
                          ),
                          () {
                            if (mounted) {
                              ref.read(mapUiStateProvider.notifier).state =
                                  MapUiState.normal;
                            }
                          },
                        );
                      },
                    ),
                  ],
                  if (xp != null) ...[
                    const SizedBox(height: CgSpacing.sm),
                    _XpChip(xp: xp),
                  ],
                ],
              ),
            ),
          ),
          Positioned(
            right: CgSpacing.md,
            bottom: CgSpacing.xxl + CgSizing.bottomNav,
            child: SafeArea(
              child: CgIconButton(
                icon: Icons.my_location,
                tooltip: 'Current location',
                onPressed: () {
                  ref.read(mapUiStateProvider.notifier).state =
                      MapUiState.locating;
                  Future<void>.delayed(
                    cgDuration(context, const Duration(milliseconds: 700)),
                    () {
                      if (mounted) {
                        ref.read(mapUiStateProvider.notifier).state =
                            MapUiState.normal;
                      }
                    },
                  );
                },
              ),
            ),
          ),
          if (ui == MapUiState.empty)
            Align(
              alignment: Alignment.center,
              child: EmptyState(
                title: 'No reports nearby',
                message:
                    'When something needs attention, it will show up on your map.',
                icon: Icons.map_outlined,
                actionLabel: 'Refresh',
                onAction: () {
                  ref.read(mapUiStateProvider.notifier).state =
                      MapUiState.normal;
                },
              ),
            ),
        ],
      ),
    );
  }

  Future<void> _openPreview(CivicReport report) async {
    ref.read(selectedReportIdProvider.notifier).state = report.id;
    await showCgBottomSheet<void>(
      context: context,
      builder: (ctx) => ReportPreviewSheet(reportId: report.id),
    );
    ref.read(selectedReportIdProvider.notifier).state = null;
  }
}

class _MapBanner extends StatelessWidget {
  const _MapBanner({required this.state, this.onRetry, this.onEnableLocation});

  final MapUiState state;
  final VoidCallback? onRetry;
  final VoidCallback? onEnableLocation;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    final (text, icon, actionLabel, action) = switch (state) {
      MapUiState.loading => (
        'Loading nearby reports…',
        Icons.hourglass_top,
        null,
        null,
      ),
      MapUiState.locating => (
        'Finding your location…',
        Icons.gps_fixed,
        null,
        null,
      ),
      MapUiState.locationDisabled => (
        'Turn on location to see what’s near you',
        Icons.location_off_outlined,
        'Enable',
        onEnableLocation,
      ),
      MapUiState.permissionDenied => (
        'Location permission needed',
        Icons.privacy_tip_outlined,
        'Enable',
        onEnableLocation,
      ),
      MapUiState.offline => (
        'You’re offline — showing last known reports',
        Icons.wifi_off,
        'Retry',
        onRetry,
      ),
      MapUiState.empty => ('No reports nearby', Icons.map_outlined, null, null),
      MapUiState.normal => ('', Icons.info, null, null),
    };
    if (text.isEmpty) return const SizedBox.shrink();

    return Material(
      color: colors.surfaceElevated,
      elevation: 2,
      borderRadius: BorderRadius.circular(CgRadius.sm),
      child: Padding(
        padding: const EdgeInsets.symmetric(
          horizontal: CgSpacing.md,
          vertical: CgSpacing.sm,
        ),
        child: Row(
          children: [
            Icon(icon, color: colors.primary, size: 20),
            const SizedBox(width: CgSpacing.xs),
            Expanded(
              child: Text(text, style: Theme.of(context).textTheme.bodyMedium),
            ),
            if (actionLabel != null && action != null)
              TextButton(onPressed: action, child: Text(actionLabel)),
          ],
        ),
      ),
    );
  }
}

class _XpChip extends ConsumerStatefulWidget {
  const _XpChip({required this.xp});

  final int xp;

  @override
  ConsumerState<_XpChip> createState() => _XpChipState();
}

class _XpChipState extends ConsumerState<_XpChip> {
  @override
  void initState() {
    super.initState();
    Future<void>.delayed(const Duration(seconds: 2), () {
      if (mounted) ref.read(lastXpToastProvider.notifier).state = null;
    });
  }

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    return Semantics(
      liveRegion: true,
      label: 'Earned ${widget.xp} experience points',
      child: Material(
        color: colors.primary,
        borderRadius: BorderRadius.circular(CgRadius.sm),
        child: Padding(
          padding: const EdgeInsets.symmetric(
            horizontal: CgSpacing.md,
            vertical: CgSpacing.xs,
          ),
          child: Text(
            '+${widget.xp} XP',
            style: Theme.of(
              context,
            ).textTheme.labelLarge?.copyWith(color: colors.textInverse),
          ),
        ),
      ),
    );
  }
}
