import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/shared/mock/models.dart';
import 'package:citygen_mobile/shared/mock/providers.dart';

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
  final _description = TextEditingController();
  bool _submitting = false;
  bool _showDuplicate = false;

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
            LocationPicker(
              label: 'Near your current location',
              onAdjust: () {
                ScaffoldMessenger.of(context).showSnackBar(
                  const SnackBar(content: Text('Pin adjusted (prototype)')),
                );
              },
            ),
            const SizedBox(height: CgSpacing.md),
            Text(
              'What’s the problem?',
              style: Theme.of(context).textTheme.titleLarge,
            ),
            const SizedBox(height: CgSpacing.sm),
            ...categories.map(
              (category) => ListTile(
                contentPadding: EdgeInsets.zero,
                leading: Icon(
                  ReportMarker.iconForKey(category.iconKey),
                  color: colors.secondary,
                ),
                title: Text(category.name),
                trailing: const Icon(Icons.chevron_right),
                onTap: () => setState(() {
                  _category = category;
                  _severity = category.defaultSeverity;
                  _step = 1;
                }),
              ),
            ),
          ] else if (_step == 1 && _category != null) ...[
            HazardBadge(label: _category!.name),
            const SizedBox(height: CgSpacing.md),
            Text('Severity', style: Theme.of(context).textTheme.titleMedium),
            const SizedBox(height: CgSpacing.xs),
            Wrap(
              spacing: CgSpacing.xs,
              children: CgSeverity.values.map((severity) {
                final selected = _severity == severity;
                return ChoiceChip(
                  label: Text(severity.name),
                  selected: selected,
                  onSelected: (_) => setState(() => _severity = severity),
                );
              }).toList(),
            ),
            const SizedBox(height: CgSpacing.md),
            Text('Evidence', style: Theme.of(context).textTheme.titleMedium),
            const SizedBox(height: CgSpacing.xs),
            MediaPicker(onPick: (_) => setState(() => _hasPhoto = true)),
            if (_hasPhoto)
              Padding(
                padding: const EdgeInsets.only(top: CgSpacing.xs),
                child: Text(
                  'Photo attached',
                  style: Theme.of(
                    context,
                  ).textTheme.bodySmall?.copyWith(color: colors.success),
                ),
              ),
            const SizedBox(height: CgSpacing.md),
            TextField(
              controller: _description,
              maxLines: 3,
              decoration: const InputDecoration(
                labelText: 'Short description (optional)',
                hintText: 'Only if the photo needs context',
              ),
            ),
            if (_showDuplicate) ...[
              const SizedBox(height: CgSpacing.md),
              Container(
                padding: const EdgeInsets.all(CgSpacing.md),
                decoration: BoxDecoration(
                  color: colors.surfaceOverlay,
                  borderRadius: BorderRadius.circular(CgRadius.md),
                  border: Border.all(
                    color: colors.warning.withValues(alpha: 0.5),
                  ),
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
                      'A similar ${_category!.name.toLowerCase()} is nearby.',
                      style: Theme.of(context).textTheme.bodyMedium?.copyWith(
                        color: colors.textSecondary,
                      ),
                    ),
                    const SizedBox(height: CgSpacing.sm),
                    SecondaryButton(
                      label: 'View existing',
                      onPressed: () {
                        final existing = ref.read(reportsProvider).first;
                        context.push('/reports/${existing.id}');
                      },
                    ),
                    const SizedBox(height: CgSpacing.xs),
                    SecondaryButton(
                      label: 'Confirm it instead',
                      onPressed: () {
                        final existing = ref.read(reportsProvider).first;
                        ref
                            .read(reportsProvider.notifier)
                            .verify(existing.id, stillThere: true);
                        ref.read(lastXpToastProvider.notifier).state = 5;
                        context.go('/');
                      },
                    ),
                    const SizedBox(height: CgSpacing.xs),
                    PrimaryButton(label: 'Report anyway', onPressed: _submit),
                  ],
                ),
              ),
            ],
            const SizedBox(height: CgSpacing.lg),
            if (!_showDuplicate)
              PrimaryButton(
                label: 'Submit',
                isLoading: _submitting,
                onPressed: () {
                  if (_category!.requiresMedia && !_hasPhoto) {
                    ScaffoldMessenger.of(context).showSnackBar(
                      const SnackBar(
                        content: Text('Add a photo for this category'),
                      ),
                    );
                    return;
                  }
                  setState(() => _showDuplicate = true);
                },
              ),
          ] else if (_step == 2) ...[
            const SizedBox(height: CgSpacing.xl),
            Icon(Icons.check_circle, size: 64, color: colors.success),
            const SizedBox(height: CgSpacing.md),
            Text(
              'Reported',
              style: Theme.of(context).textTheme.displaySmall,
              textAlign: TextAlign.center,
            ),
            const SizedBox(height: CgSpacing.xs),
            Text(
              '+10 XP',
              style: Theme.of(
                context,
              ).textTheme.titleLarge?.copyWith(color: colors.primary),
              textAlign: TextAlign.center,
            ),
            const SizedBox(height: CgSpacing.xs),
            Text(
              'Thanks for helping your city.',
              style: Theme.of(
                context,
              ).textTheme.bodyLarge?.copyWith(color: colors.textSecondary),
              textAlign: TextAlign.center,
            ),
            const SizedBox(height: CgSpacing.lg),
            PrimaryButton(
              label: 'Back to map',
              onPressed: () {
                ref.read(lastXpToastProvider.notifier).state = 10;
                context.go('/');
              },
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

  Future<void> _submit() async {
    if (_category == null || _severity == null) return;
    setState(() => _submitting = true);
    await Future<void>.delayed(const Duration(milliseconds: 500));
    ref
        .read(reportsProvider.notifier)
        .addReport(
          category: _category!,
          severity: _severity!,
          description: _description.text.trim().isEmpty
              ? null
              : _description.text.trim(),
        );
    setState(() {
      _submitting = false;
      _step = 2;
      _showDuplicate = false;
    });
  }
}
