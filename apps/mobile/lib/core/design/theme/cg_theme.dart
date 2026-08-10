import 'package:flutter/material.dart';
import 'package:flutter/services.dart';

import '../tokens/cg_colors.dart';
import '../tokens/cg_spacing.dart';
import '../tokens/cg_typography.dart';

abstract final class CgTheme {
  static ThemeData light() => _build(Brightness.light, CgColors.light);

  static ThemeData dark() => _build(Brightness.dark, CgColors.dark);

  static ThemeData _build(Brightness brightness, CgColors colors) {
    final textTheme = CgTypography.textTheme(brightness, colors);
    final isDark = brightness == Brightness.dark;

    final colorScheme = ColorScheme(
      brightness: brightness,
      primary: colors.primary,
      onPrimary: colors.textInverse,
      secondary: colors.secondary,
      onSecondary: isDark ? colors.textInverse : colors.textInverse,
      error: colors.danger,
      onError: colors.textInverse,
      surface: colors.surface,
      onSurface: colors.textPrimary,
    );

    return ThemeData(
      useMaterial3: true,
      brightness: brightness,
      colorScheme: colorScheme,
      scaffoldBackgroundColor: colors.background,
      textTheme: textTheme,
      extensions: [colors],
      appBarTheme: AppBarTheme(
        backgroundColor: colors.surface,
        foregroundColor: colors.textPrimary,
        elevation: 0,
        centerTitle: false,
        systemOverlayStyle: isDark
            ? SystemUiOverlayStyle.light
            : SystemUiOverlayStyle.dark,
        titleTextStyle: textTheme.titleLarge,
      ),
      dividerColor: colors.borderSubtle,
      inputDecorationTheme: InputDecorationTheme(
        filled: true,
        fillColor: colors.surfaceElevated,
        contentPadding: const EdgeInsets.symmetric(
          horizontal: CgSpacing.md,
          vertical: CgSpacing.sm,
        ),
        border: OutlineInputBorder(
          borderRadius: BorderRadius.circular(CgRadius.lg),
          borderSide: BorderSide(color: colors.border),
        ),
        enabledBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(CgRadius.lg),
          borderSide: BorderSide(color: colors.border),
        ),
        focusedBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(CgRadius.lg),
          borderSide: BorderSide(color: colors.focusRing, width: 2),
        ),
        hintStyle: textTheme.bodyLarge?.copyWith(color: colors.textSecondary),
      ),
      bottomSheetTheme: BottomSheetThemeData(
        backgroundColor: colors.surfaceElevated,
        surfaceTintColor: Colors.transparent,
        shape: const RoundedRectangleBorder(
          borderRadius: BorderRadius.vertical(
            top: Radius.circular(CgRadius.sheet),
          ),
        ),
      ),
      snackBarTheme: SnackBarThemeData(
        backgroundColor: colors.secondary,
        contentTextStyle: textTheme.bodyMedium?.copyWith(
          color: colors.textInverse,
        ),
        behavior: SnackBarBehavior.floating,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(CgRadius.sm),
        ),
      ),
    );
  }
}
