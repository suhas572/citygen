import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/core/network/auth_network_image.dart';
import 'package:citygen_mobile/features/auth/application/auth_controller.dart';
import 'package:citygen_mobile/features/report/application/report_detail_controller.dart';
import 'package:citygen_mobile/features/report/application/report_verification_controller.dart';
import 'package:citygen_mobile/features/report/domain/report_detail.dart';
import 'package:citygen_mobile/shared/mock/models.dart';
import 'package:citygen_mobile/shared/mock/providers.dart';

class ReportDetailScreen extends ConsumerWidget {
  const ReportDetailScreen({super.key, required this.reportId});

  final String reportId;

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final detailAsync = ref.watch(reportDetailControllerProvider(reportId));

    return detailAsync.when(
      loading: () => Scaffold(
        appBar: AppBar(title: const Text('Report')),
        body: const LoadingState(message: 'Loading report…'),
      ),
      error: (_, __) => Scaffold(
        appBar: AppBar(title: const Text('Report')),
        body: const ErrorState(
          title: 'Report not found',
          message: 'It may have expired or been removed.',
        ),
      ),
      data: (report) => _ReportDetailBody(reportId: reportId, report: report),
    );
  }
}

class _ReportDetailBody extends ConsumerStatefulWidget {
  const _ReportDetailBody({required this.reportId, required this.report});

  final String reportId;
  final ReportDetail report;

  @override
  ConsumerState<_ReportDetailBody> createState() => _ReportDetailBodyState();
}

class _ReportDetailBodyState extends ConsumerState<_ReportDetailBody> {
  final _commentController = TextEditingController();
  bool _submittingComment = false;

  @override
  void dispose() {
    _commentController.dispose();
    super.dispose();
  }

  Future<void> _submitComment() async {
    final body = _commentController.text.trim();
    if (body.isEmpty || _submittingComment) return;

    setState(() => _submittingComment = true);
    try {
      await ref
          .read(reportDetailControllerProvider(widget.reportId).notifier)
          .addComment(body);
      _commentController.clear();
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Comment posted')),
        );
      }
    } catch (_) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Could not post comment')),
        );
      }
    } finally {
      if (mounted) setState(() => _submittingComment = false);
    }
  }

  Future<void> _verify({required bool stillThere}) async {
    try {
      final result = await ref
          .read(reportVerificationControllerProvider)
          .verify(reportId: widget.reportId, stillThere: stillThere);
      if (!mounted) return;
      if (stillThere) {
        ref.read(lastXpToastProvider.notifier).state = result.xpAwarded;
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(
              'Thanks for confirming · +${result.xpAwarded} XP'
              '${result.confirmations > 0 ? ' · ${result.confirmations} confirmations' : ''}',
            ),
          ),
        );
      } else {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Thanks — we’ll update this report')),
        );
      }
    } catch (_) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Could not submit verification')),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    final report = ref.watch(reportDetailControllerProvider(widget.reportId))
            .valueOrNull ??
        widget.report;
    final colors = context.cgColors;
    final photo = report.primaryPhoto;
    final currentUserId = ref.watch(authControllerProvider).user?.uuid;

    return Scaffold(
      appBar: AppBar(title: Text(report.categoryName)),
      body: ListView(
        padding: const EdgeInsets.all(CgSpacing.lg),
        children: [
          AspectRatio(
            aspectRatio: 16 / 9,
            child: ClipRRect(
              borderRadius: BorderRadius.circular(CgRadius.lg),
              child: photo?.url != null
                  ? AuthNetworkImage(
                      url: photo!.url!,
                      errorBuilder: (_, __, ___) => _EvidencePlaceholder(
                        iconKey: report.iconKey,
                      ),
                    )
                  : _EvidencePlaceholder(iconKey: report.iconKey),
            ),
          ),
          const SizedBox(height: CgSpacing.md),
          Wrap(
            spacing: CgSpacing.xs,
            runSpacing: CgSpacing.xs,
            children: [
              HazardBadge(label: report.categoryName),
              SeverityBadge(severity: report.severity),
              HazardBadge(label: report.citizenStatusLabel),
            ],
          ),
          const SizedBox(height: CgSpacing.sm),
          Text(
            '${report.timeAgoLabel} · ${report.distanceLabel}',
            style: Theme.of(
              context,
            ).textTheme.bodyMedium?.copyWith(color: colors.textSecondary),
          ),
          const SizedBox(height: CgSpacing.sm),
          VerificationBadge(
            state: report.verification,
            confirmations: report.confirmations > 0
                ? report.confirmations
                : null,
          ),
          const SizedBox(height: CgSpacing.md),
          if (report.description != null) ...[
            Text(
              report.description!,
              style: Theme.of(context).textTheme.bodyLarge,
            ),
            const SizedBox(height: CgSpacing.md),
          ],
          Row(
            children: [
              UserAvatar(name: report.reporterDisplayName),
              const SizedBox(width: CgSpacing.sm),
              Expanded(
                child: Text(
                  'Reported by ${report.reporterDisplayName}',
                  style: Theme.of(context).textTheme.titleMedium,
                ),
              ),
            ],
          ),
          const SizedBox(height: CgSpacing.lg),
          Text(
            'Is this still there?',
            style: Theme.of(context).textTheme.titleLarge,
          ),
          const SizedBox(height: CgSpacing.sm),
          Row(
            children: [
              Expanded(
                child: PrimaryButton(
                  label: 'Yes',
                  onPressed: () => _verify(stillThere: true),
                ),
              ),
              const SizedBox(width: CgSpacing.xs),
              Expanded(
                child: SecondaryButton(
                  label: 'No',
                  onPressed: () => _verify(stillThere: false),
                ),
              ),
            ],
          ),
          const SizedBox(height: CgSpacing.lg),
          Text('Comments', style: Theme.of(context).textTheme.titleLarge),
          const SizedBox(height: CgSpacing.sm),
          TextField(
            controller: _commentController,
            minLines: 2,
            maxLines: 4,
            decoration: const InputDecoration(
              hintText: 'Add a useful update (optional)',
              border: OutlineInputBorder(),
            ),
          ),
          const SizedBox(height: CgSpacing.sm),
          Align(
            alignment: Alignment.centerRight,
            child: PrimaryButton(
              label: 'Post comment',
              isLoading: _submittingComment,
              onPressed: _submitComment,
            ),
          ),
          const SizedBox(height: CgSpacing.md),
          if (report.comments.isEmpty)
            Text(
              'No comments yet. Keep it useful — not a social feed.',
              style: Theme.of(
                context,
              ).textTheme.bodyMedium?.copyWith(color: colors.textSecondary),
            )
          else
            ...report.comments.map(
              (comment) => _CommentTile(
                comment: comment,
                isOwn: comment.authorId != null &&
                    comment.authorId == currentUserId,
                onEdit: (body) => ref
                    .read(reportDetailControllerProvider(widget.reportId).notifier)
                    .updateComment(comment.id, body),
                onDelete: () => ref
                    .read(reportDetailControllerProvider(widget.reportId).notifier)
                    .deleteComment(comment.id),
              ),
            ),
        ],
      ),
    );
  }
}

class _CommentTile extends StatelessWidget {
  const _CommentTile({
    required this.comment,
    required this.isOwn,
    required this.onEdit,
    required this.onDelete,
  });

  final ReportComment comment;
  final bool isOwn;
  final Future<void> Function(String body) onEdit;
  final Future<void> Function() onDelete;

  @override
  Widget build(BuildContext context) {
    return ListTile(
      contentPadding: EdgeInsets.zero,
      title: Row(
        children: [
          Expanded(
            child: Text(
              comment.author,
              style: Theme.of(context).textTheme.titleMedium,
            ),
          ),
          if (comment.isOfficial) const HazardBadge(label: 'Official'),
        ],
      ),
      subtitle: Text(comment.body),
      trailing: isOwn
          ? PopupMenuButton<String>(
              onSelected: (value) async {
                if (value == 'delete') {
                  await onDelete();
                  return;
                }
                if (value == 'edit' && context.mounted) {
                  await _showEditDialog(context);
                }
              },
              itemBuilder: (context) => const [
                PopupMenuItem(value: 'edit', child: Text('Edit')),
                PopupMenuItem(value: 'delete', child: Text('Delete')),
              ],
            )
          : null,
    );
  }

  Future<void> _showEditDialog(BuildContext context) async {
    final controller = TextEditingController(text: comment.body);
    final updated = await showDialog<String>(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('Edit comment'),
        content: TextField(
          controller: controller,
          minLines: 2,
          maxLines: 4,
          autofocus: true,
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: const Text('Cancel'),
          ),
          TextButton(
            onPressed: () => Navigator.pop(context, controller.text.trim()),
            child: const Text('Save'),
          ),
        ],
      ),
    );

    if (updated != null && updated.isNotEmpty) {
      await onEdit(updated);
    }
  }
}

class _EvidencePlaceholder extends StatelessWidget {
  const _EvidencePlaceholder({required this.iconKey});

  final String iconKey;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    return Container(
      decoration: BoxDecoration(
        color: colors.surfaceOverlay,
        border: Border.all(color: colors.borderSubtle),
      ),
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Icon(
            ReportMarker.iconForKey(iconKey),
            size: 40,
            color: colors.secondary,
          ),
          const SizedBox(height: CgSpacing.xs),
          Text(
            'Evidence preview',
            style: Theme.of(context).textTheme.bodySmall,
          ),
        ],
      ),
    );
  }
}
