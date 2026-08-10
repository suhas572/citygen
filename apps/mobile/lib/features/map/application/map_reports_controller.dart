import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/design/tokens/cg_enums.dart';
import 'package:citygen_mobile/core/network/dio_provider.dart';
import 'package:citygen_mobile/features/map/application/location_controller.dart';
import 'package:citygen_mobile/features/map/application/map_filters_controller.dart';
import 'package:citygen_mobile/features/map/data/map_reports_repository.dart';
import 'package:citygen_mobile/shared/mock/mock_city.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

final mapReportsRepositoryProvider = Provider<MapReportsRepository>((ref) {
  return MapReportsRepository(ref.watch(dioProvider));
});

class MapReportsController extends AsyncNotifier<List<CivicReport>> {
  @override
  Future<List<CivicReport>> build() async {
    ref.listen(locationControllerProvider, (previous, next) {
      if (next.hasFix &&
          (previous == null || previous.position != next.position)) {
        refresh();
      }
    });

    ref.listen(mapFiltersProvider, (previous, next) {
      if (previous != next) {
        refresh();
      }
    });

    return _load();
  }

  Future<void> refresh() async {
    state = const AsyncLoading();
    state = await AsyncValue.guard(_load);
  }

  CivicReport? byId(String id) {
    final reports = state.valueOrNull;
    if (reports == null) return null;
    for (final report in reports) {
      if (report.id == id) return report;
    }
    return null;
  }

  void verify(String id, {required bool stillThere}) {
    applyVerification(id, stillThere: stillThere);
  }

  void applyVerification(
    String id, {
    required bool stillThere,
    int? confirmations,
  }) {
    final reports = state.valueOrNull;
    if (reports == null) return;

    state = AsyncData([
      for (final report in reports)
        if (report.id == id)
          report.copyWith(
            confirmations: confirmations ??
                (stillThere ? report.confirmations + 1 : report.confirmations),
            verification: stillThere
                ? CgVerificationState.recentlyConfirmed
                : CgVerificationState.unverified,
            status: stillThere
                ? CgReportMarkerStatus.confirmed
                : CgReportMarkerStatus.active,
          )
        else
          report,
    ]);
  }

  void addCreatedReport(CivicReport report) {
    final reports = state.valueOrNull ?? const <CivicReport>[];
    state = AsyncData([report, ...reports]);
  }

  CivicReport addReport({
    required ReportCategory category,
    required CgSeverity severity,
    String? description,
  }) {
    final reports = state.valueOrNull ?? const <CivicReport>[];
    final report = CivicReport(
      id: 'r${reports.length + 1}_${DateTime.now().millisecondsSinceEpoch}',
      categoryId: category.id,
      categoryName: category.name,
      iconKey: category.iconKey,
      severity: severity,
      lat: 0.50,
      lng: 0.52,
      reportedAt: DateTime.now(),
      confirmations: 0,
      distanceMeters: 20,
      description: description,
      reporterName: MockCity.profile.name,
      reporterTrust: MockCity.profile.trust,
    );
    state = AsyncData([report, ...reports]);
    return report;
  }

  Future<List<CivicReport>> _load() async {
    final location = ref.read(locationControllerProvider);
    if (!location.hasFix) {
      return MockCity.seedReports();
    }

    final filters = ref.read(mapFiltersProvider);

    try {
      return await ref.read(mapReportsRepositoryProvider).fetchNearby(
        latitude: location.position.latitude,
        longitude: location.position.longitude,
        categorySlugs: filters.categoryIds.isEmpty
            ? null
            : filters.categoryIds.toList(growable: false),
        severities: filters.severities.isEmpty
            ? null
            : filters.severities.toList(growable: false),
      );
    } on DioException {
      return MockCity.seedReports();
    }
  }
}

final mapReportsControllerProvider =
    AsyncNotifierProvider<MapReportsController, List<CivicReport>>(
      MapReportsController.new,
    );
