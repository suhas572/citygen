import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/features/map/presentation/mock_map_canvas.dart';
import 'package:citygen_mobile/features/map/presentation/report_preview_sheet.dart';
import 'package:citygen_mobile/shared/mock/models.dart';
import 'package:citygen_mobile/shared/mock/providers.dart';

class MapHomeScreen extends ConsumerWidget {
  const MapHomeScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final reports = ref.watch(reportsProvider);
    final ui = ref.watch(mapUiStateProvider);
    final colors = context.cgColors;
    final xp = ref.watch(lastXpToastProvider);

    return Scaffold(
      body: Stack(
        children: [
          Positioned.fill(
            child: MockMapCanvas(
              child: LayoutBuilder(
                builder: (context, constraints) {
                  final size = Size(
                    constraints.maxWidth,
                    constraints.maxHeight,
                  );
                  if (ui == MapUiState.empty || reports.isEmpty) {
                    return const SizedBox.expand();
                  }
                  return Stack(
                    children: [
                      for (final report in reports)
                        Positioned(
                          left: mapPoint(size, report.lat, report.lng).dx - 24,
                          top: mapPoint(size, report.lat, report.lng).dy - 24,
                          child: GestureDetector(
                            onTap: () => _openPreview(context, ref, report),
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
                      // User location
                      Positioned(
                        left: mapPoint(size, 0.5, 0.5).dx - 10,
                        top: mapPoint(size, 0.5, 0.5).dy - 10,
                        child: Semantics(
                          label: 'Current location',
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
                              boxShadow: [
                                BoxShadow(
                                  color: colors.information.withValues(
                                    alpha: 0.35,
                                  ),
                                  blurRadius: 12,
                                  spreadRadius: 6,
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
                  const SizedBox(height: CgSpacing.sm),
                  Row(
                    children: [
                      CgIconButton(
                        icon: Icons.layers_outlined,
                        tooltip: 'Map filters',
                        onPressed: () => _openFilters(context, ref),
                      ),
                      const Spacer(),
                      CgIconButton(
                        icon: Icons.my_location,
                        tooltip: 'Current location',
                        onPressed: () {
                          ref.read(mapUiStateProvider.notifier).state =
                              MapUiState.locating;
                          Future<void>.delayed(
                            const Duration(milliseconds: 700),
                            () {
                              if (context.mounted) {
                                ref.read(mapUiStateProvider.notifier).state =
                                    MapUiState.normal;
                              }
                            },
                          );
                        },
                      ),
                    ],
                  ),
                  if (ui != MapUiState.normal) ...[
                    const SizedBox(height: CgSpacing.sm),
                    _MapBanner(state: ui),
                  ],
                  if (xp != null) ...[
                    const SizedBox(height: CgSpacing.sm),
                    _XpChip(xp: xp),
                  ],
                ],
              ),
            ),
          ),
          if (ui == MapUiState.empty ||
              (ui == MapUiState.normal && reports.isEmpty))
            const Align(
              alignment: Alignment.center,
              child: EmptyState(
                title: 'No reports nearby',
                message:
                    'When something needs attention, it will show up on your map.',
                icon: Icons.map_outlined,
              ),
            ),
        ],
      ),
    );
  }

  Future<void> _openPreview(
    BuildContext context,
    WidgetRef ref,
    CivicReport report,
  ) async {
    ref.read(selectedReportIdProvider.notifier).state = report.id;
    await showCgBottomSheet<void>(
      context: context,
      builder: (ctx) => ReportPreviewSheet(reportId: report.id),
    );
    ref.read(selectedReportIdProvider.notifier).state = null;
  }

  Future<void> _openFilters(BuildContext context, WidgetRef ref) async {
    await showCgBottomSheet<void>(
      context: context,
      builder: (ctx) {
        final colors = ctx.cgColors;
        return Padding(
          padding: const EdgeInsets.all(CgSpacing.lg),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text('Map layers', style: Theme.of(ctx).textTheme.titleLarge),
              const SizedBox(height: CgSpacing.sm),
              Text(
                'Filter by what you need to see. Keep the map clear.',
                style: Theme.of(
                  ctx,
                ).textTheme.bodyMedium?.copyWith(color: colors.textSecondary),
              ),
              const SizedBox(height: CgSpacing.md),
              Wrap(
                spacing: CgSpacing.xs,
                children: [
                  ActionChip(
                    label: const Text('All hazards'),
                    onPressed: () {
                      ref.read(mapUiStateProvider.notifier).state =
                          MapUiState.normal;
                      Navigator.pop(ctx);
                    },
                  ),
                  ActionChip(
                    label: const Text('Simulate empty'),
                    onPressed: () {
                      ref.read(mapUiStateProvider.notifier).state =
                          MapUiState.empty;
                      Navigator.pop(ctx);
                    },
                  ),
                  ActionChip(
                    label: const Text('Offline'),
                    onPressed: () {
                      ref.read(mapUiStateProvider.notifier).state =
                          MapUiState.offline;
                      Navigator.pop(ctx);
                    },
                  ),
                  ActionChip(
                    label: const Text('Permission denied'),
                    onPressed: () {
                      ref.read(mapUiStateProvider.notifier).state =
                          MapUiState.permissionDenied;
                      Navigator.pop(ctx);
                    },
                  ),
                ],
              ),
              const SizedBox(height: CgSpacing.lg),
            ],
          ),
        );
      },
    );
  }
}

class _MapBanner extends StatelessWidget {
  const _MapBanner({required this.state});

  final MapUiState state;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    final (text, icon) = switch (state) {
      MapUiState.loading => ('Loading nearby reports…', Icons.hourglass_top),
      MapUiState.locating => ('Finding your location…', Icons.gps_fixed),
      MapUiState.locationDisabled => (
        'Location is turned off',
        Icons.location_off_outlined,
      ),
      MapUiState.permissionDenied => (
        'Location permission needed',
        Icons.privacy_tip_outlined,
      ),
      MapUiState.offline => (
        'You’re offline — showing last known reports',
        Icons.wifi_off,
      ),
      MapUiState.empty => ('No reports nearby', Icons.map_outlined),
      MapUiState.normal => ('', Icons.info),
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
      if (mounted) {
        ref.read(lastXpToastProvider.notifier).state = null;
      }
    });
  }

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    return Material(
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
    );
  }
}
