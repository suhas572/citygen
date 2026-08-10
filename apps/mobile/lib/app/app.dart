import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/app/router.dart';
import 'package:citygen_mobile/core/design/theme/cg_theme.dart';

class CityGenApp extends ConsumerWidget {
  const CityGenApp({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final router = ref.watch(routerProvider);

    return MaterialApp.router(
      title: 'CityGen',
      debugShowCheckedModeBanner: false,
      theme: CgTheme.light(),
      darkTheme: CgTheme.dark(),
      themeMode: ThemeMode.system,
      routerConfig: router,
    );
  }
}

/// Convenience wrapper kept for tests that need ProviderScope + app.
class CityGenRoot extends StatelessWidget {
  const CityGenRoot({super.key});

  @override
  Widget build(BuildContext context) {
    return const ProviderScope(child: CityGenApp());
  }
}
