import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/core/location/user_position.dart';
import 'package:citygen_mobile/features/adopt/application/adopt_controller.dart';
import 'package:citygen_mobile/features/adopt/domain/adopt_models.dart';
import 'package:citygen_mobile/features/map/application/location_controller.dart';

class AdoptStreetScreen extends ConsumerStatefulWidget {
  const AdoptStreetScreen({super.key});

  @override
  ConsumerState<AdoptStreetScreen> createState() => _AdoptStreetScreenState();
}

class _AdoptStreetScreenState extends ConsumerState<AdoptStreetScreen> {
  @override
  void initState() {
    super.initState();
    Future.microtask(() => ref.read(adoptControllerProvider.notifier).refresh());
  }

  @override
  Widget build(BuildContext context) {
    final snapshot = ref.watch(adoptControllerProvider);
    final location = ref.watch(locationControllerProvider);
    final colors = context.cgColors;

    return Scaffold(
      appBar: AppBar(title: const Text('Adopt-a-Street')),
      body: snapshot.when(
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (error, _) => Center(child: Text(error.toString())),
        data: (data) {
          if (!data.enabled) {
            return const Center(
              child: Padding(
                padding: EdgeInsets.all(CgSpacing.lg),
                child: Text(
                  'Adopt-a-Street is not available in your city yet.',
                  textAlign: TextAlign.center,
                ),
              ),
            );
          }

          return RefreshIndicator(
            onRefresh: () => ref.read(adoptControllerProvider.notifier).refresh(),
            child: ListView(
              padding: const EdgeInsets.all(CgSpacing.lg),
              children: [
                Text(
                  'Your stewardship',
                  style: Theme.of(context).textTheme.titleLarge,
                ),
                const SizedBox(height: CgSpacing.sm),
                if (data.memberships.isEmpty)
                  Text(
                    'Adopt a nearby block to help keep it clear and report issues early.',
                    style: Theme.of(context).textTheme.bodyMedium,
                  )
                else
                  ...data.memberships.map(
                    (membership) => _MembershipCard(
                      membership: membership,
                      canCheckIn: location.state == LocationAccessState.ready,
                      onCheckIn: () => _checkIn(membership.uuid),
                      onAbandon: () => _abandon(membership.uuid),
                    ),
                  ),
                const SizedBox(height: CgSpacing.lg),
                Text(
                  'Available areas',
                  style: Theme.of(context).textTheme.titleLarge,
                ),
                const SizedBox(height: CgSpacing.sm),
                if (data.availableAreas.isEmpty)
                  Text('No open stewardship areas right now.')
                else
                  ...data.availableAreas.map(
                    (area) => Card(
                      margin: const EdgeInsets.only(bottom: CgSpacing.sm),
                      child: ListTile(
                        leading: Icon(Icons.map_outlined, color: colors.primary),
                        title: Text(area.name),
                        subtitle: Text(
                          area.description ?? '${area.radiusMeters}m stewardship zone',
                        ),
                        trailing: area.hasCapacity
                            ? TextButton(
                                onPressed: () => _adopt(area.uuid),
                                child: const Text('Adopt'),
                              )
                            : Text(
                                'Full',
                                style: TextStyle(color: colors.textSecondary),
                              ),
                      ),
                    ),
                  ),
              ],
            ),
          );
        },
      ),
    );
  }

  Future<void> _adopt(String areaUuid) async {
    try {
      await ref.read(adoptControllerProvider.notifier).adopt(areaUuid);
    } catch (error) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(error.toString())),
        );
      }
    }
  }

  Future<void> _checkIn(String membershipUuid) async {
    try {
      await ref.read(adoptControllerProvider.notifier).checkIn(membershipUuid);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Check-in recorded. Thanks for stewarding!')),
        );
      }
    } catch (error) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(error.toString())),
        );
      }
    }
  }

  Future<void> _abandon(String membershipUuid) async {
    try {
      await ref.read(adoptControllerProvider.notifier).abandon(membershipUuid);
    } catch (error) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(error.toString())),
        );
      }
    }
  }
}

class _MembershipCard extends StatelessWidget {
  const _MembershipCard({
    required this.membership,
    required this.canCheckIn,
    required this.onCheckIn,
    required this.onAbandon,
  });

  final AdoptMembership membership;
  final bool canCheckIn;
  final VoidCallback onCheckIn;
  final VoidCallback onAbandon;

  @override
  Widget build(BuildContext context) {
    final area = membership.area;
    final colors = context.cgColors;

    return Card(
      margin: const EdgeInsets.only(bottom: CgSpacing.sm),
      child: Padding(
        padding: const EdgeInsets.all(CgSpacing.md),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              area?.name ?? 'Stewardship area',
              style: Theme.of(context).textTheme.titleMedium,
            ),
            if (membership.lastCheckInAt != null) ...[
              const SizedBox(height: CgSpacing.xs),
              Text('Last check-in: ${membership.lastCheckInAt}'),
            ],
            const SizedBox(height: CgSpacing.sm),
            Row(
              children: [
                Expanded(
                  child: PrimaryButton(
                    label: 'Check in',
                    onPressed: canCheckIn ? onCheckIn : null,
                    expanded: false,
                  ),
                ),
                const SizedBox(width: CgSpacing.sm),
                TextButton(
                  onPressed: onAbandon,
                  child: Text('Leave', style: TextStyle(color: colors.danger)),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }
}
