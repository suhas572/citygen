import 'dart:convert';

import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:flutter_test/flutter_test.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/features/design_gallery/design_gallery_screen.dart';
import 'package:google_fonts/google_fonts.dart';

void main() {
  TestWidgetsFlutterBinding.ensureInitialized();
  GoogleFonts.config.allowRuntimeFetching = false;

  test('token JSON includes required semantic colors', () async {
    final raw = await rootBundle.loadString('assets/design/tokens.json');
    final json = jsonDecode(raw) as Map<String, dynamic>;
    final light = json['color']['light'] as Map<String, dynamic>;
    for (final key in [
      'primary',
      'background',
      'surface',
      'textPrimary',
      'criticalHazard',
      'saferRoute',
      'navigationRoute',
      'verified',
    ]) {
      expect(light.containsKey(key), isTrue, reason: 'missing $key');
    }
  });

  test('light and dark CgColors expose hazard spectrum', () {
    expect(CgColors.light.criticalHazard, isNot(CgColors.light.lowHazard));
    expect(CgColors.dark.saferRoute, isNot(CgColors.dark.navigationRoute));
  });

  test('spacing scale uses 4dp base', () {
    expect(CgSpacing.xxs, 4);
    expect(CgSpacing.md, 16);
    expect(CgSizing.tapMin, greaterThanOrEqualTo(48));
  });

  testWidgets('PrimaryButton renders label', (tester) async {
    await tester.pumpWidget(
      MaterialApp(
        theme: CgTheme.light(),
        home: Scaffold(
          body: PrimaryButton(label: 'Report', onPressed: () {}),
        ),
      ),
    );
    expect(find.text('Report'), findsOneWidget);
  });

  testWidgets('SaferRouteCard shows simple citizen copy', (tester) async {
    await tester.pumpWidget(
      MaterialApp(
        theme: CgTheme.light(),
        home: Scaffold(
          body: SaferRouteCard(
            hazardsAvoided: 2,
            extraMinutes: 3,
            onUseSafer: () {},
            onKeepFastest: () {},
          ),
        ),
      ),
    );
    expect(find.text('Safer route available'), findsOneWidget);
    expect(find.text('Avoids 2 road hazards'), findsOneWidget);
    expect(find.text('+3 min'), findsOneWidget);
  });

  testWidgets('SeverityBadge includes non-color icon cue', (tester) async {
    await tester.pumpWidget(
      MaterialApp(
        theme: CgTheme.light(),
        home: const Scaffold(
          body: SeverityBadge(severity: CgSeverity.critical),
        ),
      ),
    );
    expect(find.text('Critical'), findsOneWidget);
    expect(find.byIcon(Icons.priority_high), findsOneWidget);
  });

  testWidgets('ReportMarker maps icon keys', (tester) async {
    await tester.pumpWidget(
      MaterialApp(
        theme: CgTheme.light(),
        home: const Scaffold(
          body: ReportMarker(iconKey: 'flood', severity: CgSeverity.medium),
        ),
      ),
    );
    expect(find.byIcon(Icons.water_drop_outlined), findsOneWidget);
  });

  testWidgets('design gallery loads brand', (tester) async {
    await tester.pumpWidget(const DesignGalleryApp());
    await tester.pump(); // first frame
    expect(find.text('CityGen'), findsOneWidget);
    expect(find.textContaining('SEE'), findsOneWidget);
  });
}
