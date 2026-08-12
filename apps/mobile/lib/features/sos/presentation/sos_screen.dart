import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/core/location/user_position.dart';
import 'package:citygen_mobile/features/map/application/location_controller.dart';
import 'package:citygen_mobile/features/sos/application/sos_controller.dart';
import 'package:citygen_mobile/features/sos/domain/sos_models.dart';

class SosScreen extends ConsumerStatefulWidget {
  const SosScreen({super.key});

  @override
  ConsumerState<SosScreen> createState() => _SosScreenState();
}

class _SosScreenState extends ConsumerState<SosScreen> {
  String? _selectedType;
  String _description = '';
  bool _isSending = false;

  @override
  void initState() {
    super.initState();
    Future.microtask(() => ref.read(sosControllerProvider.notifier).refresh());
  }

  @override
  Widget build(BuildContext context) {
    final snapshot = ref.watch(sosControllerProvider);
    final location = ref.watch(locationControllerProvider);
    final colors = context.cgColors;

    return Scaffold(
      appBar: AppBar(
        title: const Text('Emergency SOS'),
        backgroundColor: colors.danger,
        foregroundColor: Colors.white,
      ),
      body: snapshot.when(
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (error, _) => Center(child: Text(error.toString())),
        data: (data) {
          if (!data.config.enabled) {
            return const Center(
              child: Padding(
                padding: EdgeInsets.all(CgSpacing.lg),
                child: Text(
                  'Emergency SOS is not available in your city yet.',
                  textAlign: TextAlign.center,
                ),
              ),
            );
          }

          if (data.activeEvent != null) {
            return _ActiveAlertView(event: data.activeEvent!);
          }

          final types = _availableTypes(data.config);

          return ListView(
            padding: const EdgeInsets.all(CgSpacing.lg),
            children: [
              Container(
                padding: const EdgeInsets.all(CgSpacing.md),
                decoration: BoxDecoration(
                  color: colors.danger.withValues(alpha: 0.08),
                  borderRadius: BorderRadius.circular(CgRadius.md),
                  border: Border.all(color: colors.danger.withValues(alpha: 0.3)),
                ),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      children: [
                        Icon(Icons.warning_amber_rounded, color: colors.danger),
                        const SizedBox(width: CgSpacing.sm),
                        Text(
                          'Not a replacement for 911',
                          style: Theme.of(context).textTheme.titleMedium,
                        ),
                      ],
                    ),
                    if (data.config.disclaimer != null) ...[
                      const SizedBox(height: CgSpacing.sm),
                      Text(data.config.disclaimer!),
                    ],
                  ],
                ),
              ),
              if (data.config.emergencyNumbers.isNotEmpty) ...[
                const SizedBox(height: CgSpacing.lg),
                Text('Official numbers', style: Theme.of(context).textTheme.titleMedium),
                const SizedBox(height: CgSpacing.sm),
                ...data.config.emergencyNumbers.map(
                  (entry) => ListTile(
                    contentPadding: EdgeInsets.zero,
                    leading: Icon(Icons.phone_in_talk_outlined, color: colors.primary),
                    title: Text(entry.label),
                    subtitle: Text(entry.number),
                  ),
                ),
              ],
              const SizedBox(height: CgSpacing.lg),
              Text('What do you need?', style: Theme.of(context).textTheme.titleMedium),
              const SizedBox(height: CgSpacing.sm),
              Wrap(
                spacing: CgSpacing.sm,
                runSpacing: CgSpacing.sm,
                children: types.map((type) {
                  final selected = _selectedType == type;
                  return ChoiceChip(
                    label: Text(_labelForType(type)),
                    selected: selected,
                    onSelected: (_) => setState(() => _selectedType = type),
                  );
                }).toList(growable: false),
              ),
              const SizedBox(height: CgSpacing.md),
              TextField(
                decoration: const InputDecoration(
                  labelText: 'Short description (optional)',
                  border: OutlineInputBorder(),
                ),
                maxLines: 3,
                onChanged: (value) => _description = value,
              ),
              if (location.state != LocationAccessState.ready) ...[
                const SizedBox(height: CgSpacing.md),
                Text(
                  'Location access is required to share your position with responders.',
                  style: Theme.of(context)
                      .textTheme
                      .bodySmall
                      ?.copyWith(color: colors.danger),
                ),
                const SizedBox(height: CgSpacing.sm),
                SecondaryButton(
                  label: 'Enable location',
                  onPressed: () =>
                      ref.read(locationControllerProvider.notifier).requestPermission(),
                ),
              ],
              const SizedBox(height: CgSpacing.lg),
              PrimaryButton(
                label: _isSending ? 'Sending alert…' : 'Send SOS alert',
                onPressed: _selectedType == null ||
                        _isSending ||
                        location.state != LocationAccessState.ready
                    ? null
                    : () => _sendAlert(_selectedType!),
              ),
            ],
          );
        },
      ),
    );
  }

  List<String> _availableTypes(SosConfig config) {
    if (config.enabledTypes.isEmpty) {
      return ['medical', 'safety', 'fire', 'other'];
    }

    return config.enabledTypes;
  }

  String _labelForType(String type) {
    switch (type) {
      case 'medical':
        return 'Medical';
      case 'safety':
        return 'Safety';
      case 'fire':
        return 'Fire';
      default:
        return 'Other';
    }
  }

  Future<void> _sendAlert(String type) async {
    setState(() => _isSending = true);

    try {
      await ref.read(sosControllerProvider.notifier).sendAlert(
            sosType: type,
            description: _description,
          );
    } catch (error) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(error.toString())),
        );
      }
    } finally {
      if (mounted) {
        setState(() => _isSending = false);
      }
    }
  }
}

class _ActiveAlertView extends StatelessWidget {
  const _ActiveAlertView({required this.event});

  final SosEvent event;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;

    return Padding(
      padding: const EdgeInsets.all(CgSpacing.lg),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Icon(Icons.emergency_share, size: 56, color: colors.danger),
          const SizedBox(height: CgSpacing.md),
          Text(
            event.isAcknowledged ? 'Alert acknowledged' : 'Alert active',
            style: Theme.of(context).textTheme.headlineMedium,
          ),
          const SizedBox(height: CgSpacing.sm),
          Text('Type: ${event.typeLabel}'),
          Text('Status: ${event.status}'),
          if (event.description != null && event.description!.isNotEmpty) ...[
            const SizedBox(height: CgSpacing.sm),
            Text(event.description!),
          ],
          const SizedBox(height: CgSpacing.lg),
          Text(
            event.isAcknowledged
                ? 'Responders have acknowledged your alert. Stay where you are if safe.'
                : 'Your location has been shared with city responders. Help is on the way.',
          ),
        ],
      ),
    );
  }
}
