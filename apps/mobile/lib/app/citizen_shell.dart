import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';

import 'package:citygen_mobile/core/design/design.dart';

class CitizenShell extends StatelessWidget {
  const CitizenShell({super.key, required this.navigationShell});

  final StatefulNavigationShell navigationShell;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    final onMap = navigationShell.currentIndex == 0;

    return Scaffold(
      body: navigationShell,
      floatingActionButton: onMap
          ? Semantics(
              button: true,
              label: 'Report a problem',
              child: FloatingActionButton.extended(
                onPressed: () => context.push('/report'),
                backgroundColor: colors.primary,
                foregroundColor: colors.textInverse,
                icon: const Icon(Icons.add),
                label: const Text('Report'),
              ),
            )
          : null,
      floatingActionButtonLocation: FloatingActionButtonLocation.centerDocked,
      bottomNavigationBar: NavigationBar(
        selectedIndex: navigationShell.currentIndex,
        onDestinationSelected: navigationShell.goBranch,
        backgroundColor: colors.surfaceElevated,
        indicatorColor: colors.primaryMuted,
        labelBehavior: NavigationDestinationLabelBehavior.alwaysShow,
        destinations: const [
          NavigationDestination(
            icon: Icon(Icons.map_outlined),
            selectedIcon: Icon(Icons.map),
            label: 'Map',
          ),
          NavigationDestination(
            icon: Icon(Icons.notifications_none),
            selectedIcon: Icon(Icons.notifications),
            label: 'Activity',
          ),
          NavigationDestination(
            icon: Icon(Icons.person_outline),
            selectedIcon: Icon(Icons.person),
            label: 'Profile',
          ),
        ],
      ),
    );
  }
}
