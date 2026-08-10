import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/shared/mock/providers.dart';

Future<void> showWelcomeIfNeeded(BuildContext context, WidgetRef ref) async {
  if (ref.read(welcomeSeenProvider)) return;
  await showCgBottomSheet<void>(
    context: context,
    builder: (ctx) => const _WelcomeBody(),
  );
  ref.read(welcomeSeenProvider.notifier).state = true;
}

class _WelcomeBody extends StatelessWidget {
  const _WelcomeBody();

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
            'Welcome to CityGen',
            style: Theme.of(context).textTheme.headlineMedium,
          ),
          const SizedBox(height: CgSpacing.xs),
          Text(
            'Understand your city in seconds.',
            style: Theme.of(
              context,
            ).textTheme.bodyMedium?.copyWith(color: colors.textSecondary),
          ),
          const SizedBox(height: CgSpacing.lg),
          const _Pillar(
            icon: Icons.map_outlined,
            title: 'SEE',
            body: 'This map shows what is happening around you.',
          ),
          const _Pillar(
            icon: Icons.add_circle_outline,
            title: 'REPORT',
            body: 'Spot a problem? Report it in seconds.',
          ),
          const _Pillar(
            icon: Icons.alt_route,
            title: 'GO SAFER',
            body: 'Search a destination — we’ll help you avoid hazards.',
          ),
          const SizedBox(height: CgSpacing.lg),
          PrimaryButton(
            label: 'Got it',
            onPressed: () => Navigator.pop(context),
          ),
        ],
      ),
    );
  }
}

class _Pillar extends StatelessWidget {
  const _Pillar({required this.icon, required this.title, required this.body});

  final IconData icon;
  final String title;
  final String body;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    return Padding(
      padding: const EdgeInsets.only(bottom: CgSpacing.md),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Icon(icon, color: colors.primary, size: 28),
          const SizedBox(width: CgSpacing.sm),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(title, style: Theme.of(context).textTheme.titleMedium),
                Text(
                  body,
                  style: Theme.of(
                    context,
                  ).textTheme.bodyMedium?.copyWith(color: colors.textSecondary),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}
