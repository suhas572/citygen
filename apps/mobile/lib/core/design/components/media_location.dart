import 'package:flutter/material.dart';

import '../tokens/cg_colors.dart';
import '../tokens/cg_spacing.dart';

enum CgMediaKind { photo, video, audio }

/// Media entry control — full capture pipeline for video/audio arrives later.
class MediaPicker extends StatelessWidget {
  const MediaPicker({
    super.key,
    required this.onPick,
    this.allowed = const [
      CgMediaKind.photo,
      CgMediaKind.video,
      CgMediaKind.audio,
    ],
  });

  final ValueChanged<CgMediaKind> onPick;
  final List<CgMediaKind> allowed;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    return Wrap(
      spacing: CgSpacing.xs,
      runSpacing: CgSpacing.xs,
      children: [
        if (allowed.contains(CgMediaKind.photo))
          _chip(
            context,
            colors,
            Icons.photo_camera_outlined,
            'Photo',
            CgMediaKind.photo,
          ),
        if (allowed.contains(CgMediaKind.video))
          _chip(
            context,
            colors,
            Icons.videocam_outlined,
            'Video',
            CgMediaKind.video,
          ),
        if (allowed.contains(CgMediaKind.audio))
          _chip(
            context,
            colors,
            Icons.mic_none_outlined,
            'Audio',
            CgMediaKind.audio,
          ),
      ],
    );
  }

  Widget _chip(
    BuildContext context,
    CgColors colors,
    IconData icon,
    String label,
    CgMediaKind kind,
  ) {
    return Material(
      color: colors.surfaceOverlay,
      borderRadius: BorderRadius.circular(CgRadius.sm),
      child: InkWell(
        onTap: () => onPick(kind),
        borderRadius: BorderRadius.circular(CgRadius.sm),
        child: Padding(
          padding: const EdgeInsets.symmetric(
            horizontal: CgSpacing.sm,
            vertical: CgSpacing.xs,
          ),
          child: Row(
            mainAxisSize: MainAxisSize.min,
            children: [
              Icon(icon, size: 20, color: colors.primary),
              const SizedBox(width: CgSpacing.xxs),
              Text(label, style: Theme.of(context).textTheme.labelMedium),
            ],
          ),
        ),
      ),
    );
  }
}

/// Adjustable location affordance — map pin UX completes in report phases.
class LocationPicker extends StatelessWidget {
  const LocationPicker({super.key, required this.label, this.onAdjust});

  final String label;
  final VoidCallback? onAdjust;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    return ListTile(
      contentPadding: EdgeInsets.zero,
      leading: Icon(Icons.my_location, color: colors.primary),
      title: Text(label, style: Theme.of(context).textTheme.bodyLarge),
      subtitle: Text(
        'Adjust pin on map',
        style: Theme.of(context).textTheme.bodySmall,
      ),
      trailing: onAdjust == null
          ? null
          : TextButton(onPressed: onAdjust, child: const Text('Adjust')),
    );
  }
}
