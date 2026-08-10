import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';

import 'package:citygen_mobile/app/citizen_shell.dart';
import 'package:citygen_mobile/features/activity/presentation/activity_screen.dart';
import 'package:citygen_mobile/features/design_gallery/design_gallery_screen.dart';
import 'package:citygen_mobile/features/map/presentation/map_home_screen.dart';
import 'package:citygen_mobile/features/navigation/presentation/active_navigation_screen.dart';
import 'package:citygen_mobile/features/navigation/presentation/destination_search_screen.dart';
import 'package:citygen_mobile/features/navigation/presentation/route_preview_screen.dart';
import 'package:citygen_mobile/features/profile/presentation/profile_screen.dart';
import 'package:citygen_mobile/features/report/presentation/report_detail_screen.dart';
import 'package:citygen_mobile/features/report/presentation/report_flow_screen.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

final _rootKey = GlobalKey<NavigatorState>();

GoRouter createRouter() {
  return GoRouter(
    navigatorKey: _rootKey,
    initialLocation: '/',
    routes: [
      StatefulShellRoute.indexedStack(
        builder: (context, state, navigationShell) {
          return CitizenShell(navigationShell: navigationShell);
        },
        branches: [
          StatefulShellBranch(
            routes: [
              GoRoute(
                path: '/',
                builder: (context, state) => const MapHomeScreen(),
              ),
            ],
          ),
          StatefulShellBranch(
            routes: [
              GoRoute(
                path: '/activity',
                builder: (context, state) => const ActivityScreen(),
              ),
            ],
          ),
          StatefulShellBranch(
            routes: [
              GoRoute(
                path: '/profile',
                builder: (context, state) => const ProfileScreen(),
              ),
            ],
          ),
        ],
      ),
      GoRoute(
        path: '/report',
        parentNavigatorKey: _rootKey,
        builder: (context, state) => const ReportFlowScreen(),
      ),
      GoRoute(
        path: '/reports/:id',
        parentNavigatorKey: _rootKey,
        builder: (context, state) =>
            ReportDetailScreen(reportId: state.pathParameters['id']!),
      ),
      GoRoute(
        path: '/search',
        parentNavigatorKey: _rootKey,
        builder: (context, state) => const DestinationSearchScreen(),
      ),
      GoRoute(
        path: '/routes',
        parentNavigatorKey: _rootKey,
        builder: (context, state) {
          final place = state.extra as PlaceSuggestion?;
          if (place == null) {
            return const Scaffold(
              body: Center(child: Text('Missing destination')),
            );
          }
          return RoutePreviewScreen(destination: place);
        },
      ),
      GoRoute(
        path: '/navigation',
        parentNavigatorKey: _rootKey,
        builder: (context, state) => const ActiveNavigationScreen(),
      ),
      GoRoute(
        path: '/leaderboard',
        parentNavigatorKey: _rootKey,
        builder: (context, state) => const LeaderboardScreen(),
      ),
      GoRoute(
        path: '/design-gallery',
        parentNavigatorKey: _rootKey,
        builder: (context, state) => Scaffold(
          appBar: AppBar(title: const Text('Design system')),
          body: const DesignGalleryEmbedded(),
        ),
      ),
    ],
  );
}
