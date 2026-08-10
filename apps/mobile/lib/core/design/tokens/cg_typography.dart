import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';

import 'cg_colors.dart';

/// Typography roles: Display → Map Label.
abstract final class CgTypography {
  static TextTheme textTheme(Brightness brightness, CgColors colors) {
    final display = GoogleFonts.soraTextTheme();
    final body = GoogleFonts.sourceSans3TextTheme();
    final primary = colors.textPrimary;
    final secondary = colors.textSecondary;

    TextStyle sora(
      TextStyle? base, {
      double? size,
      FontWeight? weight,
      double? height,
      double? letterSpacing,
      Color? color,
    }) {
      return GoogleFonts.sora(
        textStyle: base,
        fontSize: size,
        fontWeight: weight,
        height: height,
        letterSpacing: letterSpacing,
        color: color,
      );
    }

    TextStyle source(
      TextStyle? base, {
      double? size,
      FontWeight? weight,
      double? height,
      double? letterSpacing,
      Color? color,
    }) {
      return GoogleFonts.sourceSans3(
        textStyle: base,
        fontSize: size,
        fontWeight: weight,
        height: height,
        letterSpacing: letterSpacing,
        color: color,
      );
    }

    return TextTheme(
      displayLarge: sora(
        display.displayLarge,
        size: 40,
        weight: FontWeight.w600,
        height: 1.15,
        letterSpacing: -0.5,
        color: primary,
      ),
      displayMedium: sora(
        display.displayMedium,
        size: 32,
        weight: FontWeight.w600,
        height: 1.2,
        letterSpacing: -0.4,
        color: primary,
      ),
      displaySmall: sora(
        display.displaySmall,
        size: 24,
        weight: FontWeight.w600,
        height: 1.25,
        letterSpacing: -0.2,
        color: primary,
      ),
      headlineMedium: sora(
        display.headlineMedium,
        size: 20,
        weight: FontWeight.w600,
        height: 1.3,
        color: primary,
      ),
      titleLarge: sora(
        display.titleLarge,
        size: 18,
        weight: FontWeight.w600,
        height: 1.35,
        color: primary,
      ),
      titleMedium: sora(
        display.titleMedium,
        size: 16,
        weight: FontWeight.w600,
        height: 1.3,
        color: primary,
      ),
      bodyLarge: source(
        body.bodyLarge,
        size: 16,
        weight: FontWeight.w400,
        height: 1.5,
        color: primary,
      ),
      bodyMedium: source(
        body.bodyMedium,
        size: 14,
        weight: FontWeight.w400,
        height: 1.45,
        color: primary,
      ),
      bodySmall: source(
        body.bodySmall,
        size: 12,
        weight: FontWeight.w400,
        height: 1.35,
        letterSpacing: 0.1,
        color: secondary,
      ),
      labelLarge: sora(
        display.labelLarge,
        size: 16,
        weight: FontWeight.w600,
        height: 1.25,
        letterSpacing: 0.1,
        color: primary,
      ),
      labelMedium: source(
        body.labelMedium,
        size: 14,
        weight: FontWeight.w600,
        height: 1.3,
        letterSpacing: 0.1,
        color: primary,
      ),
      labelSmall: source(
        body.labelSmall,
        size: 11,
        weight: FontWeight.w600,
        height: 1.2,
        letterSpacing: 0.2,
        color: secondary,
      ),
    );
  }

  /// Map label role (compact).
  static TextStyle mapLabel(CgColors colors) => GoogleFonts.sourceSans3(
    fontSize: 11,
    fontWeight: FontWeight.w600,
    height: 1.2,
    letterSpacing: 0.2,
    color: colors.textPrimary,
  );
}
