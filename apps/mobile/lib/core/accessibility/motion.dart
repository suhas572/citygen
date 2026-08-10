import 'package:flutter/material.dart';

/// Respects system reduced-motion preference for prototype animations.
Duration cgDuration(BuildContext context, Duration normal) {
  final disable = MediaQuery.disableAnimationsOf(context);
  if (disable) return Duration.zero;
  return normal;
}
