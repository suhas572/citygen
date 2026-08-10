/// Spacing scale (4dp base). Prefer aliases over magic numbers.
abstract final class CgSpacing {
  static const double xxs = 4;
  static const double xs = 8;
  static const double sm = 12;
  static const double md = 16;
  static const double lg = 24;
  static const double xl = 32;
  static const double xxl = 48;

  static const List<double> scale = [0, 4, 8, 12, 16, 20, 24, 32, 40, 48, 64];
}

abstract final class CgRadius {
  static const double xs = 8;
  static const double sm = 12;
  static const double md = 16;
  static const double lg = 20;
  static const double xl = 28;
  static const double sheet = 24;
  static const double marker = 20;
}

abstract final class CgSizing {
  static const double tapMin = 48;
  static const double iconSm = 16;
  static const double iconMd = 24;
  static const double iconLg = 32;
  static const double marker = 40;
  static const double fab = 56;
  static const double bottomNav = 64;
  static const double searchBarHeight = 52;
  static const double buttonHeight = 52;
}

abstract final class CgMotion {
  static const Duration fast = Duration(milliseconds: 150);
  static const Duration normal = Duration(milliseconds: 250);
  static const Duration slow = Duration(milliseconds: 400);
  static const Duration sheet = Duration(milliseconds: 320);
}
