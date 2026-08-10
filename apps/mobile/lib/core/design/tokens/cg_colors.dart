import 'package:flutter/material.dart';

/// Semantic CityGen colors for one brightness.
@immutable
class CgColors extends ThemeExtension<CgColors> {
  const CgColors({
    required this.primary,
    required this.primaryHover,
    required this.primaryMuted,
    required this.secondary,
    required this.background,
    required this.backgroundGradientEnd,
    required this.surface,
    required this.surfaceElevated,
    required this.surfaceOverlay,
    required this.textPrimary,
    required this.textSecondary,
    required this.textInverse,
    required this.border,
    required this.borderSubtle,
    required this.success,
    required this.warning,
    required this.danger,
    required this.information,
    required this.verified,
    required this.resolved,
    required this.criticalHazard,
    required this.highHazard,
    required this.mediumHazard,
    required this.lowHazard,
    required this.navigationRoute,
    required this.saferRoute,
    required this.mapChrome,
    required this.scrim,
    required this.focusRing,
  });

  final Color primary;
  final Color primaryHover;
  final Color primaryMuted;
  final Color secondary;
  final Color background;
  final Color backgroundGradientEnd;
  final Color surface;
  final Color surfaceElevated;
  final Color surfaceOverlay;
  final Color textPrimary;
  final Color textSecondary;
  final Color textInverse;
  final Color border;
  final Color borderSubtle;
  final Color success;
  final Color warning;
  final Color danger;
  final Color information;
  final Color verified;
  final Color resolved;
  final Color criticalHazard;
  final Color highHazard;
  final Color mediumHazard;
  final Color lowHazard;
  final Color navigationRoute;
  final Color saferRoute;
  final Color mapChrome;
  final Color scrim;
  final Color focusRing;

  static const light = CgColors(
    primary: Color(0xFF0F766E),
    primaryHover: Color(0xFF0D9488),
    primaryMuted: Color(0xFFCCFBF1),
    secondary: Color(0xFF1E3A5F),
    background: Color(0xFFE8EEF2),
    backgroundGradientEnd: Color(0xFFF4F7F9),
    surface: Color(0xFFFFFFFF),
    surfaceElevated: Color(0xFFFFFFFF),
    surfaceOverlay: Color(0xFFF1F5F9),
    textPrimary: Color(0xFF0F172A),
    textSecondary: Color(0xFF475569),
    textInverse: Color(0xFFF8FAFC),
    border: Color(0xFFCBD5E1),
    borderSubtle: Color(0xFFE2E8F0),
    success: Color(0xFF059669),
    warning: Color(0xFFD97706),
    danger: Color(0xFFDC2626),
    information: Color(0xFF2563EB),
    verified: Color(0xFF0D9488),
    resolved: Color(0xFF64748B),
    criticalHazard: Color(0xFFB91C1C),
    highHazard: Color(0xFFEA580C),
    mediumHazard: Color(0xFFD97706),
    lowHazard: Color(0xFFCA8A04),
    navigationRoute: Color(0xFF2563EB),
    saferRoute: Color(0xFF059669),
    mapChrome: Color(0xCC0F172A),
    scrim: Color(0x660F172A),
    focusRing: Color(0xFF0F766E),
  );

  static const dark = CgColors(
    primary: Color(0xFF2DD4BF),
    primaryHover: Color(0xFF5EEAD4),
    primaryMuted: Color(0xFF134E4A),
    secondary: Color(0xFF93C5FD),
    background: Color(0xFF0B1220),
    backgroundGradientEnd: Color(0xFF111827),
    surface: Color(0xFF152033),
    surfaceElevated: Color(0xFF1C2A40),
    surfaceOverlay: Color(0xFF243247),
    textPrimary: Color(0xFFF1F5F9),
    textSecondary: Color(0xFF94A3B8),
    textInverse: Color(0xFF0F172A),
    border: Color(0xFF334155),
    borderSubtle: Color(0xFF1E293B),
    success: Color(0xFF34D399),
    warning: Color(0xFFFBBF24),
    danger: Color(0xFFF87171),
    information: Color(0xFF60A5FA),
    verified: Color(0xFF2DD4BF),
    resolved: Color(0xFF94A3B8),
    criticalHazard: Color(0xFFF87171),
    highHazard: Color(0xFFFB923C),
    mediumHazard: Color(0xFFFBBF24),
    lowHazard: Color(0xFFFACC15),
    navigationRoute: Color(0xFF60A5FA),
    saferRoute: Color(0xFF34D399),
    mapChrome: Color(0xCCF8FAFC),
    scrim: Color(0x99000000),
    focusRing: Color(0xFF2DD4BF),
  );

  @override
  CgColors copyWith({
    Color? primary,
    Color? primaryHover,
    Color? primaryMuted,
    Color? secondary,
    Color? background,
    Color? backgroundGradientEnd,
    Color? surface,
    Color? surfaceElevated,
    Color? surfaceOverlay,
    Color? textPrimary,
    Color? textSecondary,
    Color? textInverse,
    Color? border,
    Color? borderSubtle,
    Color? success,
    Color? warning,
    Color? danger,
    Color? information,
    Color? verified,
    Color? resolved,
    Color? criticalHazard,
    Color? highHazard,
    Color? mediumHazard,
    Color? lowHazard,
    Color? navigationRoute,
    Color? saferRoute,
    Color? mapChrome,
    Color? scrim,
    Color? focusRing,
  }) {
    return CgColors(
      primary: primary ?? this.primary,
      primaryHover: primaryHover ?? this.primaryHover,
      primaryMuted: primaryMuted ?? this.primaryMuted,
      secondary: secondary ?? this.secondary,
      background: background ?? this.background,
      backgroundGradientEnd:
          backgroundGradientEnd ?? this.backgroundGradientEnd,
      surface: surface ?? this.surface,
      surfaceElevated: surfaceElevated ?? this.surfaceElevated,
      surfaceOverlay: surfaceOverlay ?? this.surfaceOverlay,
      textPrimary: textPrimary ?? this.textPrimary,
      textSecondary: textSecondary ?? this.textSecondary,
      textInverse: textInverse ?? this.textInverse,
      border: border ?? this.border,
      borderSubtle: borderSubtle ?? this.borderSubtle,
      success: success ?? this.success,
      warning: warning ?? this.warning,
      danger: danger ?? this.danger,
      information: information ?? this.information,
      verified: verified ?? this.verified,
      resolved: resolved ?? this.resolved,
      criticalHazard: criticalHazard ?? this.criticalHazard,
      highHazard: highHazard ?? this.highHazard,
      mediumHazard: mediumHazard ?? this.mediumHazard,
      lowHazard: lowHazard ?? this.lowHazard,
      navigationRoute: navigationRoute ?? this.navigationRoute,
      saferRoute: saferRoute ?? this.saferRoute,
      mapChrome: mapChrome ?? this.mapChrome,
      scrim: scrim ?? this.scrim,
      focusRing: focusRing ?? this.focusRing,
    );
  }

  @override
  CgColors lerp(ThemeExtension<CgColors>? other, double t) {
    if (other is! CgColors) return this;
    return CgColors(
      primary: Color.lerp(primary, other.primary, t)!,
      primaryHover: Color.lerp(primaryHover, other.primaryHover, t)!,
      primaryMuted: Color.lerp(primaryMuted, other.primaryMuted, t)!,
      secondary: Color.lerp(secondary, other.secondary, t)!,
      background: Color.lerp(background, other.background, t)!,
      backgroundGradientEnd: Color.lerp(
        backgroundGradientEnd,
        other.backgroundGradientEnd,
        t,
      )!,
      surface: Color.lerp(surface, other.surface, t)!,
      surfaceElevated: Color.lerp(surfaceElevated, other.surfaceElevated, t)!,
      surfaceOverlay: Color.lerp(surfaceOverlay, other.surfaceOverlay, t)!,
      textPrimary: Color.lerp(textPrimary, other.textPrimary, t)!,
      textSecondary: Color.lerp(textSecondary, other.textSecondary, t)!,
      textInverse: Color.lerp(textInverse, other.textInverse, t)!,
      border: Color.lerp(border, other.border, t)!,
      borderSubtle: Color.lerp(borderSubtle, other.borderSubtle, t)!,
      success: Color.lerp(success, other.success, t)!,
      warning: Color.lerp(warning, other.warning, t)!,
      danger: Color.lerp(danger, other.danger, t)!,
      information: Color.lerp(information, other.information, t)!,
      verified: Color.lerp(verified, other.verified, t)!,
      resolved: Color.lerp(resolved, other.resolved, t)!,
      criticalHazard: Color.lerp(criticalHazard, other.criticalHazard, t)!,
      highHazard: Color.lerp(highHazard, other.highHazard, t)!,
      mediumHazard: Color.lerp(mediumHazard, other.mediumHazard, t)!,
      lowHazard: Color.lerp(lowHazard, other.lowHazard, t)!,
      navigationRoute: Color.lerp(navigationRoute, other.navigationRoute, t)!,
      saferRoute: Color.lerp(saferRoute, other.saferRoute, t)!,
      mapChrome: Color.lerp(mapChrome, other.mapChrome, t)!,
      scrim: Color.lerp(scrim, other.scrim, t)!,
      focusRing: Color.lerp(focusRing, other.focusRing, t)!,
    );
  }
}

extension CgColorsX on BuildContext {
  CgColors get cgColors => Theme.of(this).extension<CgColors>()!;
}
