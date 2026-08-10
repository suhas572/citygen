import 'package:flutter/material.dart';

import '../tokens/cg_colors.dart';
import '../tokens/cg_spacing.dart';

class PrimaryButton extends StatelessWidget {
  const PrimaryButton({
    super.key,
    required this.label,
    required this.onPressed,
    this.isLoading = false,
    this.expanded = true,
  });

  final String label;
  final VoidCallback? onPressed;
  final bool isLoading;
  final bool expanded;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    final child = isLoading
        ? SizedBox(
            width: 22,
            height: 22,
            child: CircularProgressIndicator(
              strokeWidth: 2.5,
              color: colors.textInverse,
            ),
          )
        : Text(
            label,
            style: Theme.of(
              context,
            ).textTheme.labelLarge?.copyWith(color: colors.textInverse),
          );

    final button = ConstrainedBox(
      constraints: const BoxConstraints(
        minHeight: CgSizing.buttonHeight,
        minWidth: CgSizing.tapMin,
      ),
      child: FilledButton(
        onPressed: isLoading ? null : onPressed,
        style: FilledButton.styleFrom(
          backgroundColor: colors.primary,
          disabledBackgroundColor: colors.primary.withValues(alpha: 0.4),
          foregroundColor: colors.textInverse,
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(CgRadius.md),
          ),
          padding: const EdgeInsets.symmetric(
            horizontal: CgSpacing.lg,
            vertical: CgSpacing.sm,
          ),
        ),
        child: child,
      ),
    );

    if (!expanded) return button;
    return SizedBox(width: double.infinity, child: button);
  }
}

class SecondaryButton extends StatelessWidget {
  const SecondaryButton({
    super.key,
    required this.label,
    required this.onPressed,
    this.expanded = true,
  });

  final String label;
  final VoidCallback? onPressed;
  final bool expanded;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    final button = ConstrainedBox(
      constraints: const BoxConstraints(
        minHeight: CgSizing.buttonHeight,
        minWidth: CgSizing.tapMin,
      ),
      child: OutlinedButton(
        onPressed: onPressed,
        style: OutlinedButton.styleFrom(
          foregroundColor: colors.textPrimary,
          side: BorderSide(color: colors.border),
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(CgRadius.md),
          ),
          padding: const EdgeInsets.symmetric(
            horizontal: CgSpacing.lg,
            vertical: CgSpacing.sm,
          ),
        ),
        child: Text(label, style: Theme.of(context).textTheme.labelLarge),
      ),
    );

    if (!expanded) return button;
    return SizedBox(width: double.infinity, child: button);
  }
}

class CgIconButton extends StatelessWidget {
  const CgIconButton({
    super.key,
    required this.icon,
    required this.onPressed,
    required this.tooltip,
    this.background,
  });

  final IconData icon;
  final VoidCallback? onPressed;
  final String tooltip;
  final Color? background;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    return Tooltip(
      message: tooltip,
      child: Material(
        color: background ?? colors.surfaceElevated,
        elevation: 2,
        shadowColor: colors.scrim,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(CgRadius.sm),
          side: BorderSide(color: colors.borderSubtle),
        ),
        child: InkWell(
          onTap: onPressed,
          borderRadius: BorderRadius.circular(CgRadius.sm),
          child: SizedBox(
            width: CgSizing.tapMin,
            height: CgSizing.tapMin,
            child: Icon(
              icon,
              color: colors.textPrimary,
              size: CgSizing.iconMd,
              semanticLabel: tooltip,
            ),
          ),
        ),
      ),
    );
  }
}
