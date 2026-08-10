import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:google_fonts/google_fonts.dart';

import 'package:citygen_mobile/app/app.dart';
import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/shared/mock/mock_city.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/design/theme/cg_theme.dart';
import 'package:citygen_mobile/features/onboarding/welcome_sheet.dart';
import '../support/auth_test_overrides.dart';

Future<void> pumpCitizenApp(WidgetTester tester) async {
  await tester.pumpWidget(
    ProviderScope(
      overrides: authenticatedAppOverrides(),
      child: const CityGenApp(),
    ),
  );
  await tester.pumpAndSettle();
  await tester.pump();
  await tester.pumpAndSettle();
  if (find.text('Got it').evaluate().isNotEmpty) {
    await tester.tap(find.text('Got it'));
    await tester.pumpAndSettle();
  }
}

void main() {
  TestWidgetsFlutterBinding.ensureInitialized();
  GoogleFonts.config.allowRuntimeFetching = false;

  testWidgets('Auth welcome explains CityGen value', (tester) async {
    await tester.pumpWidget(
      ProviderScope(
        overrides: unauthenticatedAppOverrides(),
        child: const CityGenApp(),
      ),
    );
    await tester.pumpAndSettle();

    expect(find.text('CityGen'), findsOneWidget);
    expect(find.text('Sign in'), findsOneWidget);
    expect(find.text('Create account'), findsOneWidget);
  });

  testWidgets('Map welcome explains SEE REPORT GO SAFER', (tester) async {
    await tester.pumpWidget(
      ProviderScope(
        child: MaterialApp(
          theme: CgTheme.light(),
          home: Consumer(
            builder: (context, ref, _) {
              WidgetsBinding.instance.addPostFrameCallback((_) {
                showWelcomeIfNeeded(context, ref);
              });
              return const Scaffold(body: SizedBox());
            },
          ),
        ),
      ),
    );
    await tester.pumpAndSettle();

    expect(find.text('Welcome to CityGen'), findsOneWidget);
    expect(find.text('SEE'), findsOneWidget);
    expect(find.text('REPORT'), findsOneWidget);
    expect(find.text('GO SAFER'), findsOneWidget);
  });

  testWidgets('SEE: map home shows search and report action', (tester) async {
    await pumpCitizenApp(tester);

    expect(find.text('Where are you going?'), findsOneWidget);
    expect(find.text('Report'), findsOneWidget);
  });

  testWidgets('REPORT: category grid opens from FAB', (tester) async {
    await pumpCitizenApp(tester);

    await tester.tap(find.byType(FloatingActionButton));
    await tester.pumpAndSettle();

    expect(find.text('What’s the problem?'), findsOneWidget);
    expect(find.text('Pothole'), findsOneWidget);
  });

  testWidgets('GO SAFER: search leads to safer route offer', (tester) async {
    await pumpCitizenApp(tester);

    await tester.tap(find.byKey(const Key('destination-search')));
    await tester.pumpAndSettle();

    await tester.tap(find.text(MockCity.places.first.name).last);
    await tester.pumpAndSettle();

    expect(find.text('Safer route available'), findsOneWidget);
    expect(find.text('Use safer route'), findsOneWidget);
  });

  testWidgets('Preview uses Is this still there verification', (tester) async {
    await pumpCitizenApp(tester);

    await tester.tap(find.byType(ReportMarker).first);
    await tester.pumpAndSettle();

    expect(find.text('Is this still there?'), findsOneWidget);
    expect(find.text('Yes'), findsOneWidget);
    expect(find.text('View details'), findsOneWidget);
  });

  testWidgets('Profile shows Your impact', (tester) async {
    await pumpCitizenApp(tester);

    await tester.tap(find.text('Profile'));
    await tester.pumpAndSettle();

    expect(find.text('Your impact'), findsOneWidget);
    expect(find.text('Guardian · Level 4'), findsOneWidget);
  });

  testWidgets('Activity consolidates updates', (tester) async {
    await pumpCitizenApp(tester);

    await tester.tap(find.text('Activity'));
    await tester.pumpAndSettle();

    expect(find.text('Is this still there?'), findsOneWidget);
    expect(find.text('Badge unlocked'), findsOneWidget);
  });
}
