import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/core/location/user_position.dart';
import 'package:citygen_mobile/features/map/application/location_controller.dart';
import 'package:citygen_mobile/features/map/application/map_reports_controller.dart';
import 'package:citygen_mobile/features/map/presentation/citygen_map_view.dart';
import 'package:citygen_mobile/features/map/presentation/map_filter_bar.dart';
import 'package:citygen_mobile/features/map/presentation/report_preview_sheet.dart';
import 'package:citygen_mobile/features/onboarding/location_primer_sheet.dart';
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
    WidgetsBinding.instance.addPostFrameCallback((_) async {
      if (!mounted) return;
      await showWelcomeIfNeeded(context, ref);
      if (!mounted) return;
      await showLocationPrimerIfNeeded(context, ref);
      if (!mounted) return;
      await ref.read(locationControllerProvider.notifier).requestPermission();
    });
  }

  MapUiState _mapUiState(
    LocationSnapshot location,
    MapUiState manual,
    AsyncValue<List<CivicReport>> reportsAsync,
  ) {
    if (manual == MapUiState.offline) return MapUiState.offline;
    if (manual == MapUiState.loading || reportsAsync.isLoading) {
      return MapUiState.loading;
    }

    if (manual == MapUiState.empty ||
        (reportsAsync.hasValue && reportsAsync.requireValue.isEmpty)) {
      return MapUiState.empty;
    }

    return switch (location.state) {
      LocationAccessState.locating || LocationAccessState.unknown =>
        MapUiState.locating,
      LocationAccessState.serviceDisabled => MapUiState.locationDisabled,
      LocationAccessState.permissionDenied ||
      LocationAccessState.permissionDeniedForever =>
        MapUiState.permissionDenied,
      LocationAccessState.error => MapUiState.offline,
      LocationAccessState.ready => MapUiState.normal,
    };
  }

  Future<void> _handleEnableLocation() async {
    final location = ref.read(locationControllerProvider);
    if (location.state == LocationAccessState.permissionDeniedForever ||
        location.state == LocationAccessState.serviceDisabled) {
      await ref.read(locationControllerProvider.notifier).openSettings();
      return;
    }

    await ref.read(locationControllerProvider.notifier).requestPermission();
  }

  Future<void> _handleRecenter() async {
    await ref.read(locationControllerProvider.notifier).refresh();
    await recenterMapOnUser(ref);
  }

  Future<void> _refreshReports() async {
    ref.read(mapUiStateProvider.notifier).state = MapUiState.loading;
    await ref.read(mapReportsControllerProvider.notifier).refresh();
    if (mounted) {
      ref.read(mapUiStateProvider.notifier).state = MapUiState.normal;
    }
  }

  @override
  Widget build(BuildContext context) {
    final reportsAsync = ref.watch(mapReportsControllerProvider);
    final reports = ref.watch(filteredReportsProvider);
    final manualUi = ref.watch(mapUiStateProvider);
    final location = ref.watch(locationControllerProvider);
    final ui = _mapUiState(location, manualUi, reportsAsync);
    final xp = ref.watch(lastXpToastProvider);
    final selectedReportId = ref.watch(selectedReportIdProvider);
    final showMarkers = ui != MapUiState.empty && reports.isNotEmpty;

    return Scaffold(
      body: Stack(
        children: [
          Positioned.fill(
            child: CityGenMapView(
              reports: reports,
              selectedReportId: selectedReportId,
              onReportTap: _openPreview,
              showMarkers: showMarkers,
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
                      onRetry: _refreshReports,
                      onEnableLocation: _handleEnableLocation,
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
            left: 0,
            right: 0,
            bottom: CgSizing.bottomNav + CgSpacing.md,
            child: const SafeArea(
              top: false,
              child: MapFilterBar(),
            ),
          ),
          Positioned(
            right: CgSpacing.md,
            bottom: CgSpacing.xxl + CgSizing.bottomNav,
            child: SafeArea(
              child: CgIconButton(
                icon: Icons.my_location,
                tooltip: 'Current location',
                onPressed: _handleRecenter,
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
                onAction: _refreshReports,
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
