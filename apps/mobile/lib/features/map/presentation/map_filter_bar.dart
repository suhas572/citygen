import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/features/map/application/map_filters_controller.dart';
import 'package:citygen_mobile/shared/mock/providers.dart';

class MapFilterBar extends ConsumerWidget {
  const MapFilterBar({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final categories = ref.watch(categoriesProvider);
    final filters = ref.watch(mapFiltersProvider);
    final colors = context.cgColors;

    return SingleChildScrollView(
      scrollDirection: Axis.horizontal,
      padding: const EdgeInsets.symmetric(horizontal: CgSpacing.md),
      child: Row(
        children: [
          for (final severity in CgSeverity.values)
            Padding(
              padding: const EdgeInsets.only(right: CgSpacing.xs),
              child: FilterChip(
                label: Text(_severityLabel(severity)),
                selected: filters.severities.contains(severity),
                onSelected: (_) => ref
                    .read(mapFiltersProvider.notifier)
                    .toggleSeverity(severity),
                selectedColor: colors.primary.withValues(alpha: 0.15),
              ),
            ),
          for (final category in categories.take(4))
            Padding(
              padding: const EdgeInsets.only(right: CgSpacing.xs),
              child: FilterChip(
                label: Text(category.name),
                selected: filters.categoryIds.contains(category.id),
                onSelected: (_) => ref
                    .read(mapFiltersProvider.notifier)
                    .toggleCategory(category.id),
                selectedColor: colors.primary.withValues(alpha: 0.15),
              ),
            ),
          if (filters.isActive)
            TextButton(
              onPressed: () => ref.read(mapFiltersProvider.notifier).clear(),
              child: const Text('Clear'),
            ),
        ],
      ),
    );
  }

  String _severityLabel(CgSeverity severity) {
    return switch (severity) {
      CgSeverity.low => 'Low',
      CgSeverity.medium => 'Medium',
      CgSeverity.high => 'High',
      CgSeverity.critical => 'Critical',
    };
  }
}
