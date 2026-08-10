import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

import 'package:citygen_mobile/app/router.dart';
import 'package:citygen_mobile/core/design/theme/cg_theme.dart';

class CityGenApp extends StatefulWidget {
  const CityGenApp({super.key});

  @override
  State<CityGenApp> createState() => _CityGenAppState();
}

class _CityGenAppState extends State<CityGenApp> {
  late final GoRouter _router = createRouter();

  @override
  Widget build(BuildContext context) {
    return MaterialApp.router(
      title: 'CityGen',
      debugShowCheckedModeBanner: false,
      theme: CgTheme.light(),
      darkTheme: CgTheme.dark(),
      themeMode: ThemeMode.system,
      routerConfig: _router,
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
