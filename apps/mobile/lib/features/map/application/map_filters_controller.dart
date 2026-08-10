import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/design/tokens/cg_enums.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

class MapReportFilters {
  const MapReportFilters({
    this.categoryIds = const {},
    this.severities = const {},
  });

  final Set<String> categoryIds;
  final Set<CgSeverity> severities;

  bool get isActive => categoryIds.isNotEmpty || severities.isNotEmpty;

  MapReportFilters copyWith({
    Set<String>? categoryIds,
    Set<CgSeverity>? severities,
  }) {
    return MapReportFilters(
      categoryIds: categoryIds ?? this.categoryIds,
      severities: severities ?? this.severities,
    );
  }

  bool matches(CivicReport report) {
    if (categoryIds.isNotEmpty && !categoryIds.contains(report.categoryId)) {
      return false;
    }
    if (severities.isNotEmpty && !severities.contains(report.severity)) {
      return false;
    }
    return true;
  }
}

class MapFiltersController extends Notifier<MapReportFilters> {
  @override
  MapReportFilters build() => const MapReportFilters();

  void toggleCategory(String categoryId) {
    final next = Set<String>.from(state.categoryIds);
    if (next.contains(categoryId)) {
      next.remove(categoryId);
    } else {
      next.add(categoryId);
    }
    state = state.copyWith(categoryIds: next);
  }

  void toggleSeverity(CgSeverity severity) {
    final next = Set<CgSeverity>.from(state.severities);
    if (next.contains(severity)) {
      next.remove(severity);
    } else {
      next.add(severity);
    }
    state = state.copyWith(severities: next);
  }

  void clear() {
    state = const MapReportFilters();
  }
}

final mapFiltersProvider =
    NotifierProvider<MapFiltersController, MapReportFilters>(
      MapFiltersController.new,
    );
