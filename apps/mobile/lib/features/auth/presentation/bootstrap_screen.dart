import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/features/auth/application/auth_controller.dart';

class BootstrapScreen extends ConsumerWidget {
  const BootstrapScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final bootstrap = ref.watch(authBootstrapProvider);

    return bootstrap.when(
      loading: () => const Scaffold(
        body: Center(child: CircularProgressIndicator()),
      ),
      error: (_, _) => Scaffold(
        body: Center(
          child: Padding(
            padding: const EdgeInsets.all(CgSpacing.lg),
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                const Text('Could not start CityGen.'),
                const SizedBox(height: CgSpacing.md),
                PrimaryButton(
                  label: 'Retry',
                  onPressed: () => ref.invalidate(authBootstrapProvider),
                ),
              ],
            ),
          ),
        ),
      ),
      data: (_) => const Scaffold(
        body: Center(child: CircularProgressIndicator()),
      ),
    );
  }
}
