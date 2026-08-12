import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

import 'package:citygen_mobile/app/citizen_shell.dart';
import 'package:citygen_mobile/features/activity/presentation/activity_screen.dart';
import 'package:citygen_mobile/features/auth/application/auth_controller.dart';
import 'package:citygen_mobile/features/auth/presentation/auth_welcome_screen.dart';
import 'package:citygen_mobile/features/auth/presentation/bootstrap_screen.dart';
import 'package:citygen_mobile/features/auth/presentation/phone_otp_screen.dart';
import 'package:citygen_mobile/features/auth/presentation/sign_in_screen.dart';
import 'package:citygen_mobile/features/auth/presentation/sign_up_screen.dart';
import 'package:citygen_mobile/features/design_gallery/design_gallery_screen.dart';
import 'package:citygen_mobile/features/leaderboard/presentation/leaderboard_screen.dart';
import 'package:citygen_mobile/features/map/presentation/map_home_screen.dart';
import 'package:citygen_mobile/features/navigation/presentation/active_navigation_screen.dart';
import 'package:citygen_mobile/features/navigation/presentation/destination_search_screen.dart';
import 'package:citygen_mobile/features/navigation/presentation/route_preview_screen.dart';
import 'package:citygen_mobile/features/polls/presentation/polls_screen.dart';
import 'package:citygen_mobile/features/adopt/application/adopt_controller.dart';
import 'package:citygen_mobile/features/adopt/presentation/adopt_street_screen.dart';
import 'package:citygen_mobile/features/profile/presentation/edit_profile_screen.dart';
import 'package:citygen_mobile/features/profile/presentation/profile_screen.dart';
import 'package:citygen_mobile/features/sos/presentation/sos_screen.dart';
import 'package:citygen_mobile/features/report/presentation/report_detail_screen.dart';
import 'package:citygen_mobile/features/report/presentation/report_flow_screen.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

final _rootKey = GlobalKey<NavigatorState>();

final routerProvider = Provider<GoRouter>((ref) {
  final auth = ref.watch(authControllerProvider);
  final bootstrap = ref.watch(authBootstrapProvider);

  return GoRouter(
    navigatorKey: _rootKey,
    initialLocation: '/bootstrap',
    redirect: (context, state) {
      final location = state.matchedLocation;
      final isBootstrap = location == '/bootstrap';
      final isAuthRoute = location.startsWith('/auth');

      if (bootstrap.isLoading) {
        return isBootstrap ? null : '/bootstrap';
      }

      if (bootstrap.hasError) {
        return isBootstrap ? null : '/bootstrap';
      }

      if (auth.status == AuthStatus.unknown) {
        return isBootstrap ? null : '/bootstrap';
      }

      if (!auth.isAuthenticated) {
        if (isAuthRoute) {
          return null;
        }

        return '/auth/welcome';
      }

      if (isAuthRoute || isBootstrap) {
        return '/';
      }

      return null;
    },
    routes: [
      GoRoute(
        path: '/bootstrap',
        builder: (context, state) => const BootstrapScreen(),
      ),
      GoRoute(
        path: '/auth/welcome',
        builder: (context, state) => const AuthWelcomeScreen(),
      ),
      GoRoute(
        path: '/auth/sign-in',
        builder: (context, state) => const SignInScreen(),
      ),
      GoRoute(
        path: '/auth/sign-up',
        builder: (context, state) => const SignUpScreen(),
      ),
      GoRoute(
        path: '/auth/phone',
        builder: (context, state) => const PhoneOtpScreen(),
      ),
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
        path: '/profile/edit',
        parentNavigatorKey: _rootKey,
        builder: (context, state) => const EditProfileScreen(),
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
        path: '/polls',
        parentNavigatorKey: _rootKey,
        builder: (context, state) => const PollsScreen(),
      ),
      GoRoute(
        path: '/adopt-a-street',
        parentNavigatorKey: _rootKey,
        builder: (context, state) => const AdoptStreetScreen(),
      ),
      GoRoute(
        path: '/sos',
        parentNavigatorKey: _rootKey,
        builder: (context, state) => const SosScreen(),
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
});
