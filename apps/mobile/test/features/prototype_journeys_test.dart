import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:google_fonts/google_fonts.dart';

import 'package:citygen_mobile/app/app.dart';
import 'package:citygen_mobile/shared/mock/mock_city.dart';

void main() {
  TestWidgetsFlutterBinding.ensureInitialized();
  GoogleFonts.config.allowRuntimeFetching = false;

  testWidgets('SEE: map home shows brand search and markers', (tester) async {
    await tester.pumpWidget(const CityGenRoot());
    await tester.pumpAndSettle();

    expect(find.text('Where are you going?'), findsOneWidget);
    expect(find.text('Map'), findsWidgets);
    expect(find.text('Report'), findsOneWidget);
  });

  testWidgets('REPORT: opens report flow from FAB', (tester) async {
    await tester.pumpWidget(const CityGenRoot());
    await tester.pumpAndSettle();

    await tester.tap(find.byType(FloatingActionButton));
    await tester.pumpAndSettle();

    expect(find.text('What’s the problem?'), findsOneWidget);
    expect(find.text('Pothole'), findsWidgets);
  });

  testWidgets('GO SAFER: search leads to safer route offer', (tester) async {
    await tester.pumpWidget(const CityGenRoot());
    await tester.pumpAndSettle();

    await tester.tap(find.byKey(const Key('destination-search')));
    await tester.pumpAndSettle();

    expect(find.text('Suggested'), findsOneWidget);
    await tester.tap(find.text(MockCity.places.first.name).last);
    await tester.pumpAndSettle();

    expect(find.text('Safer route available'), findsOneWidget);
    expect(find.text('Use safer route'), findsOneWidget);
    expect(find.text('Keep fastest'), findsOneWidget);
  });

  testWidgets('Profile shows Your impact', (tester) async {
    await tester.pumpWidget(const CityGenRoot());
    await tester.pumpAndSettle();

    await tester.tap(find.text('Profile'));
    await tester.pumpAndSettle();

    expect(find.text('Your impact'), findsOneWidget);
    expect(find.text('Guardian · Level 4'), findsOneWidget);
    expect(find.text('Badges'), findsOneWidget);
  });

  testWidgets('Activity consolidates updates', (tester) async {
    await tester.pumpWidget(const CityGenRoot());
    await tester.pumpAndSettle();

    await tester.tap(find.text('Activity'));
    await tester.pumpAndSettle();

    expect(find.text('Is this still there?'), findsOneWidget);
    expect(find.text('Badge unlocked'), findsOneWidget);
  });
}
