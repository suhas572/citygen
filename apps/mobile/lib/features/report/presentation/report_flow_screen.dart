import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

import 'package:citygen_mobile/core/accessibility/motion.dart';
import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/core/location/user_position.dart';
import 'package:citygen_mobile/features/auth/application/auth_controller.dart';
import 'package:citygen_mobile/features/map/application/location_controller.dart';
import 'package:citygen_mobile/features/report/application/report_repository_provider.dart';
import 'package:citygen_mobile/features/report/presentation/photo_evidence_picker.dart';
import 'package:citygen_mobile/shared/mock/models.dart';
import 'package:citygen_mobile/shared/mock/providers.dart';
import 'package:image_picker/image_picker.dart';

class ReportFlowScreen extends ConsumerStatefulWidget {
  const ReportFlowScreen({super.key});

  @override
  ConsumerState<ReportFlowScreen> createState() => _ReportFlowScreenState();
}

class _ReportFlowScreenState extends ConsumerState<ReportFlowScreen> {
  int _step = 0;
  ReportCategory? _category;
  CgSeverity? _severity;
  bool _hasPhoto = false;
  XFile? _photoFile;
  bool _showSeverity = false;
  final _description = TextEditingController();
  bool _submitting = false;
  bool _showDuplicate = false;
  String? _duplicateReportId;
  int? _aiDuplicateRisk;
  int _xpAwarded = 10;

  @override
  void dispose() {
    _description.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final categories = ref.watch(categoriesProvider);
    final colors = context.cgColors;

    return Scaffold(
      appBar: AppBar(
        title: Text(_title),
        leading: IconButton(
          icon: const Icon(Icons.close),
          tooltip: 'Close',
          onPressed: () => context.pop(),
        ),
      ),
      body: ListView(
        padding: const EdgeInsets.all(CgSpacing.lg),
        children: [
          if (_step == 0) ...[
            const LocationPicker(label: 'Near your current location'),
            const SizedBox(height: CgSpacing.md),
            Text(
              'What’s the problem?',
              style: Theme.of(context).textTheme.titleLarge,
            ),
            const SizedBox(height: CgSpacing.sm),
            GridView.builder(
              shrinkWrap: true,
              physics: const NeverScrollableScrollPhysics(),
              gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                crossAxisCount: 2,
                mainAxisSpacing: CgSpacing.xs,
                crossAxisSpacing: CgSpacing.xs,
                childAspectRatio: 2.4,
              ),
              itemCount: categories.length,
              itemBuilder: (context, index) {
                final category = categories[index];
                return Semantics(
                  button: true,
                  label: 'Report ${category.name}',
                  child: Material(
                    color: colors.surfaceOverlay,
                    borderRadius: BorderRadius.circular(CgRadius.sm),
                    child: InkWell(
                      borderRadius: BorderRadius.circular(CgRadius.sm),
                      onTap: () => setState(() {
                        _category = category;
                        _severity = category.defaultSeverity;
                        _step = 1;
                      }),
                      child: Padding(
                        padding: const EdgeInsets.symmetric(
                          horizontal: CgSpacing.sm,
                          vertical: CgSpacing.xs,
                        ),
                        child: Row(
                          children: [
                            Icon(
                              ReportMarker.iconForKey(category.iconKey),
                              color: colors.secondary,
                              size: 22,
                            ),
                            const SizedBox(width: CgSpacing.xs),
                            Expanded(
                              child: Text(
                                category.name,
                                style: Theme.of(context).textTheme.labelMedium,
                                maxLines: 2,
                                overflow: TextOverflow.ellipsis,
                              ),
                            ),
                          ],
                        ),
                      ),
                    ),
                  ),
                );
              },
            ),
          ] else if (_step == 1 && _category != null) ...[
            HazardBadge(label: _category!.name),
            const SizedBox(height: CgSpacing.md),
            if (_showSeverity) ...[
              Text('Severity', style: Theme.of(context).textTheme.titleMedium),
              const SizedBox(height: CgSpacing.xs),
              Wrap(
                spacing: CgSpacing.xs,
                children: CgSeverity.values.map((severity) {
                  return ChoiceChip(
                    label: Text(severity.name),
                    selected: _severity == severity,
                    onSelected: (_) => setState(() => _severity = severity),
                  );
                }).toList(),
              ),
              const SizedBox(height: CgSpacing.md),
            ] else
              Row(
                children: [
                  SeverityBadge(severity: _severity!),
                  const SizedBox(width: CgSpacing.xs),
                  TextButton(
                    onPressed: () => setState(() => _showSeverity = true),
                    child: const Text('Change'),
                  ),
                ],
              ),
            const SizedBox(height: CgSpacing.md),
            Text('Add a photo', style: Theme.of(context).textTheme.titleMedium),
            const SizedBox(height: CgSpacing.xs),
            PhotoEvidencePicker(
              onPhotoSelected: (file) => setState(() {
                _photoFile = file;
                _hasPhoto = true;
              }),
              onPhotoCleared: () => setState(() {
                _photoFile = null;
                _hasPhoto = false;
              }),
            ),
            const SizedBox(height: CgSpacing.md),
            TextField(
              controller: _description,
              maxLines: 2,
              decoration: const InputDecoration(
                hintText: 'Short note (optional)',
              ),
            ),
            if (_showDuplicate) ...[
              const SizedBox(height: CgSpacing.md),
              _DuplicatePanel(
                categoryName: _category!.name,
                aiDuplicateRisk: _aiDuplicateRisk,
                onView: () {
                  final reportId = _duplicateReportId ??
                      ref.read(reportsProvider).firstOrNull?.id;
                  if (reportId != null) {
                    context.push('/reports/$reportId');
                  }
                },
                onConfirm: () {
                  final reportId = _duplicateReportId ??
                      ref.read(reportsProvider).firstOrNull?.id;
                  if (reportId != null) {
                    ref
                        .read(reportsNotifierProvider)
                        .verify(reportId, stillThere: true);
                  }
                  ref.read(lastXpToastProvider.notifier).state = 5;
                  context.go('/');
                },
                onReportAnyway: () => _submit(linkedPrimaryUuid: _duplicateReportId),
              ),
            ],
            const SizedBox(height: CgSpacing.lg),
            if (!_showDuplicate)
              PrimaryButton(
                label: 'Submit',
                isLoading: _submitting,
                onPressed: _onSubmitTap,
              ),
          ] else if (_step == 2) ...[
            const SizedBox(height: CgSpacing.xl),
            Semantics(
              liveRegion: true,
              label: 'Reported. Plus 10 experience points.',
              child: Column(
                children: [
                  Icon(Icons.check_circle, size: 64, color: colors.success),
                  const SizedBox(height: CgSpacing.md),
                  Text(
                    'Reported',
                    style: Theme.of(context).textTheme.displaySmall,
                    textAlign: TextAlign.center,
                  ),
                  const SizedBox(height: CgSpacing.xs),
                  Text(
                    '+$_xpAwarded XP',
                    style: Theme.of(
                      context,
                    ).textTheme.titleLarge?.copyWith(color: colors.primary),
                    textAlign: TextAlign.center,
                  ),
                  const SizedBox(height: CgSpacing.xs),
                  Text(
                    'Thanks for helping your city.',
                    style: Theme.of(context).textTheme.bodyLarge?.copyWith(
                      color: colors.textSecondary,
                    ),
                    textAlign: TextAlign.center,
                  ),
                ],
              ),
            ),
          ],
        ],
      ),
    );
  }

  String get _title {
    if (_step == 0) return 'Report';
    if (_step == 2) return 'Done';
    return _category?.name ?? 'Report';
  }

  UserPosition _reportPosition() {
    return ref.read(locationControllerProvider).position;
  }

  Future<void> _onSubmitTap() async {
    if (_category == null) return;
    if (_category!.requiresMedia && !_hasPhoto) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Add a photo for this category')),
      );
      return;
    }

    setState(() => _submitting = true);

    final position = _reportPosition();
    final repository = ref.read(reportRepositoryProvider);

    try {
      final duplicates = await repository.checkDuplicates(
        categorySlug: _category!.id,
        latitude: position.latitude,
        longitude: position.longitude,
        description: _description.text.trim(),
      );

      if (!mounted) return;

      if (duplicates.hasDuplicates) {
        setState(() {
          _submitting = false;
          _showDuplicate = true;
          _duplicateReportId = duplicates.candidates.firstOrNull?.uuid;
          _aiDuplicateRisk = duplicates.aiDuplicateRisk;
        });
        return;
      }
    } catch (_) {
      final existing = ref.read(reportsProvider);
      if (existing.isNotEmpty) {
        setState(() {
          _submitting = false;
          _showDuplicate = true;
          _duplicateReportId = existing.first.id;
        });
        return;
      }
    }

    await _submit();
  }

  Future<void> _submit({String? linkedPrimaryUuid}) async {
    if (_category == null || _severity == null) return;
    setState(() => _submitting = true);

    final position = _reportPosition();
    final repository = ref.read(reportRepositoryProvider);
    final reporterName = ref.read(authControllerProvider).user?.name ?? 'You';

    try {
      final created = await repository.createReport(
        categorySlug: _category!.id,
        severity: _severity!,
        latitude: position.latitude,
        longitude: position.longitude,
        locationAccuracy: position.accuracyMeters,
        description: _description.text.trim().isEmpty
            ? null
            : _description.text.trim(),
        mediaAttached: _hasPhoto,
        linkedPrimaryUuid: linkedPrimaryUuid,
      );
      final submitted = created.report;
      _xpAwarded = created.xpAwarded;

      if (_photoFile != null) {
        await repository.uploadReportMedia(
          reportUuid: submitted.uuid,
          file: _photoFile!,
        );
      }

      final mapReport = repository.toMapReport(
        report: submitted,
        center: position,
        reporterName: reporterName,
      );

      ref.read(reportsNotifierProvider).addCreatedReport(mapReport);
    } catch (_) {
      ref.read(reportsNotifierProvider).addReport(
            category: _category!,
            severity: _severity!,
            description: _description.text.trim().isEmpty
                ? null
                : _description.text.trim(),
          );
    }

    if (!mounted) return;
    setState(() {
      _submitting = false;
      _step = 2;
      _showDuplicate = false;
    });
    ref.read(lastXpToastProvider.notifier).state = _xpAwarded;
    Future<void>.delayed(
      cgDuration(context, const Duration(milliseconds: 1400)),
      () {
        if (mounted) context.go('/');
      },
    );
  }
}

class _DuplicatePanel extends StatelessWidget {
  const _DuplicatePanel({
    required this.categoryName,
    this.aiDuplicateRisk,
    required this.onView,
    required this.onConfirm,
    required this.onReportAnyway,
  });

  final String categoryName;
  final int? aiDuplicateRisk;
  final VoidCallback onView;
  final VoidCallback onConfirm;
  final VoidCallback onReportAnyway;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    return Container(
      padding: const EdgeInsets.all(CgSpacing.md),
      decoration: BoxDecoration(
        color: colors.surfaceOverlay,
        borderRadius: BorderRadius.circular(CgRadius.md),
        border: Border.all(color: colors.warning.withValues(alpha: 0.5)),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            'This may already be reported.',
            style: Theme.of(context).textTheme.titleMedium,
          ),
          const SizedBox(height: CgSpacing.xs),
          Text(
            'A similar ${categoryName.toLowerCase()} is nearby.',
            style: Theme.of(
              context,
            ).textTheme.bodyMedium?.copyWith(color: colors.textSecondary),
          ),
          if (aiDuplicateRisk != null && aiDuplicateRisk! >= 70) ...[
            const SizedBox(height: CgSpacing.xs),
            Text(
              'AI check: high similarity (${aiDuplicateRisk}%).',
              style: Theme.of(context).textTheme.bodySmall,
            ),
          ],
          const SizedBox(height: CgSpacing.sm),
          SecondaryButton(label: 'View existing', onPressed: onView),
          const SizedBox(height: CgSpacing.xs),
          SecondaryButton(label: 'Confirm it', onPressed: onConfirm),
          const SizedBox(height: CgSpacing.xs),
          PrimaryButton(label: 'Report anyway', onPressed: onReportAnyway),
        ],
      ),
    );
  }
}
