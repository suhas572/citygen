import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/features/map/application/map_reports_controller.dart';
import 'package:citygen_mobile/features/notifications/application/notifications_controller.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

class ActivityScreen extends ConsumerWidget {
  const ActivityScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final items = ref.watch(notificationsControllerProvider).valueOrNull ?? const [];
    final colors = context.cgColors;

    return Scaffold(
      appBar: AppBar(title: const Text('Activity')),
      body: items.isEmpty
          ? const EmptyState(
              title: 'You’re all caught up',
              message:
                  'Report updates and verification requests will appear here.',
            )
          : ListView.separated(
              padding: const EdgeInsets.all(CgSpacing.lg),
              itemCount: items.length,
              separatorBuilder: (_, _) => const SizedBox(height: CgSpacing.xs),
              itemBuilder: (context, index) {
                final item = items[index];
                return ListTile(
                  contentPadding: const EdgeInsets.symmetric(
                    vertical: CgSpacing.xxs,
                  ),
                  leading: CircleAvatar(
                    backgroundColor: colors.primaryMuted,
                    child: Icon(_icon(item.kind), color: colors.primary),
                  ),
                  title: Text(
                    item.title,
                    style: Theme.of(context).textTheme.titleMedium,
                  ),
                  subtitle: Text(item.subtitle),
                  onTap: () {
                    if (item.kind == ActivityKind.verificationRequest ||
                        item.kind == ActivityKind.myReport) {
                      final reports =
                          ref.read(mapReportsControllerProvider).valueOrNull ??
                          const [];
                      if (reports.isNotEmpty) {
                        context.push('/reports/${reports.first.id}');
                      }
                    }
                  },
                );
              },
            ),
    );
  }

  IconData _icon(ActivityKind kind) {
    return switch (kind) {
      ActivityKind.verificationRequest => Icons.help_outline,
      ActivityKind.myReport => Icons.flag_outlined,
      ActivityKind.achievement => Icons.emoji_events_outlined,
      ActivityKind.resolution => Icons.task_alt,
      ActivityKind.comment => Icons.chat_bubble_outline,
      ActivityKind.notification => Icons.notifications_outlined,
    };
  }
}
