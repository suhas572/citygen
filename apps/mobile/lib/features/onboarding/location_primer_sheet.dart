import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/shared/mock/providers.dart';

Future<void> showLocationPrimerIfNeeded(
  BuildContext context,
  WidgetRef ref,
) async {
  if (ref.read(locationPrimerSeenProvider)) return;

  await showCgBottomSheet<void>(
    context: context,
    builder: (ctx) => const _LocationPrimerBody(),
  );
  ref.read(locationPrimerSeenProvider.notifier).state = true;
}

class _LocationPrimerBody extends StatelessWidget {
  const _LocationPrimerBody();

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;

    return Padding(
      padding: const EdgeInsets.fromLTRB(
        CgSpacing.lg,
        0,
        CgSpacing.lg,
        CgSpacing.lg,
      ),
      child: Column(
        mainAxisSize: MainAxisSize.min,
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            'See what is near you',
            style: Theme.of(context).textTheme.headlineMedium,
          ),
          const SizedBox(height: CgSpacing.xs),
          Text(
            'CityGen uses your location to show nearby reports and help you report hazards accurately.',
            style: Theme.of(
              context,
            ).textTheme.bodyMedium?.copyWith(color: colors.textSecondary),
          ),
          const SizedBox(height: CgSpacing.md),
          Row(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Icon(Icons.shield_outlined, color: colors.primary),
              const SizedBox(width: CgSpacing.sm),
              Expanded(
                child: Text(
                  'Your exact movement is not shared publicly. Only report locations are visible to others.',
                  style: Theme.of(context).textTheme.bodyMedium,
                ),
              ),
            ],
          ),
          const SizedBox(height: CgSpacing.lg),
          PrimaryButton(
            label: 'Continue',
            onPressed: () => Navigator.pop(context),
          ),
        ],
      ),
    );
  }
}
