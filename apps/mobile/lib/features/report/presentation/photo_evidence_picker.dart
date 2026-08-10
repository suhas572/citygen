import 'package:flutter/material.dart';
import 'package:image_picker/image_picker.dart';

import 'package:citygen_mobile/core/design/tokens/cg_colors.dart';
import 'package:citygen_mobile/core/design/tokens/cg_spacing.dart';

class PhotoEvidencePicker extends StatefulWidget {
  const PhotoEvidencePicker({
    super.key,
    required this.onPhotoSelected,
    this.onPhotoCleared,
  });

  final ValueChanged<XFile> onPhotoSelected;
  final VoidCallback? onPhotoCleared;

  @override
  State<PhotoEvidencePicker> createState() => _PhotoEvidencePickerState();
}

class _PhotoEvidencePickerState extends State<PhotoEvidencePicker> {
  final _picker = ImagePicker();
  XFile? _selected;

  Future<void> _pickPhoto() async {
    final photo = await _picker.pickImage(
      source: ImageSource.camera,
      imageQuality: 80,
      maxWidth: 1920,
    );

    if (photo == null || !mounted) {
      return;
    }

    setState(() => _selected = photo);
    widget.onPhotoSelected(photo);
  }

  void _clearPhoto() {
    setState(() => _selected = null);
    widget.onPhotoCleared?.call();
  }

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Wrap(
          spacing: CgSpacing.xs,
          runSpacing: CgSpacing.xs,
          children: [
            Material(
              color: colors.surfaceOverlay,
              borderRadius: BorderRadius.circular(CgRadius.sm),
              child: InkWell(
                onTap: _pickPhoto,
                borderRadius: BorderRadius.circular(CgRadius.sm),
                child: Padding(
                  padding: const EdgeInsets.symmetric(
                    horizontal: CgSpacing.sm,
                    vertical: CgSpacing.xs,
                  ),
                  child: Row(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      Icon(
                        Icons.photo_camera_outlined,
                        size: 20,
                        color: colors.primary,
                      ),
                      const SizedBox(width: CgSpacing.xxs),
                      Text(
                        _selected == null ? 'Take photo' : 'Retake photo',
                        style: Theme.of(context).textTheme.labelMedium,
                      ),
                    ],
                  ),
                ),
              ),
            ),
            if (_selected != null)
              TextButton(onPressed: _clearPhoto, child: const Text('Remove')),
          ],
        ),
        if (_selected != null) ...[
          const SizedBox(height: CgSpacing.xs),
          Text(
            _selected!.name,
            style: Theme.of(
              context,
            ).textTheme.bodySmall?.copyWith(color: colors.success),
          ),
        ],
      ],
    );
  }
}
