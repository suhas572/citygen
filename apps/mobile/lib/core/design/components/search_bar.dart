import 'package:flutter/material.dart';

import '../tokens/cg_colors.dart';
import '../tokens/cg_spacing.dart';

class CgSearchBar extends StatelessWidget {
  const CgSearchBar({
    super.key,
    this.controller,
    this.onTap,
    this.onChanged,
    this.readOnly = false,
    this.hintText = 'Where are you going?',
  });

  final TextEditingController? controller;
  final VoidCallback? onTap;
  final ValueChanged<String>? onChanged;
  final bool readOnly;
  final String hintText;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    final field = TextField(
      controller: controller,
      onTap: onTap,
      onChanged: onChanged,
      readOnly: readOnly,
      enableInteractiveSelection: !readOnly,
      style: Theme.of(context).textTheme.bodyLarge,
      decoration: InputDecoration(
        hintText: hintText,
        prefixIcon: Icon(
          Icons.search,
          color: colors.textSecondary,
          semanticLabel: 'Search',
        ),
        border: InputBorder.none,
        enabledBorder: InputBorder.none,
        focusedBorder: InputBorder.none,
        filled: true,
        fillColor: colors.surfaceElevated,
        contentPadding: const EdgeInsets.symmetric(vertical: CgSpacing.sm),
      ),
    );

    return Material(
      elevation: 3,
      shadowColor: colors.scrim,
      borderRadius: BorderRadius.circular(CgRadius.lg),
      color: colors.surfaceElevated,
      child: SizedBox(
        height: CgSizing.searchBarHeight,
        child: readOnly && onTap != null
            ? InkWell(
                key: const Key('destination-search'),
                borderRadius: BorderRadius.circular(CgRadius.lg),
                onTap: onTap,
                child: IgnorePointer(child: field),
              )
            : field,
      ),
    );
  }
}
