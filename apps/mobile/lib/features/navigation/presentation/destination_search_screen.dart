import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/features/navigation/application/destination_search_controller.dart';
import 'package:citygen_mobile/features/navigation/application/recent_destinations_controller.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

class DestinationSearchScreen extends ConsumerStatefulWidget {
  const DestinationSearchScreen({super.key});

  @override
  ConsumerState<DestinationSearchScreen> createState() =>
      _DestinationSearchScreenState();
}

class _DestinationSearchScreenState
    extends ConsumerState<DestinationSearchScreen> {
  final _controller = TextEditingController();

  @override
  void dispose() {
    _controller.dispose();
    super.dispose();
  }

  Future<void> _selectPlace(PlaceSuggestion place) async {
    await ref.read(recentDestinationsControllerProvider.notifier).remember(place);
    if (!mounted) return;
    context.push('/routes', extra: place);
  }

  @override
  Widget build(BuildContext context) {
    final search = ref.watch(destinationSearchControllerProvider);
    final recentAsync = ref.watch(recentDestinationsControllerProvider);
    final recent = recentAsync.maybeWhen(
      data: (places) => places,
      orElse: () => const <PlaceSuggestion>[],
    );
    final visible = search.visiblePlaces(search.query, recent);

    return Scaffold(
      appBar: AppBar(title: const Text('Where are you going?')),
      body: ListView(
        padding: const EdgeInsets.all(CgSpacing.lg),
        children: [
          CgSearchBar(
            controller: _controller,
            onChanged: (value) => ref
                .read(destinationSearchControllerProvider.notifier)
                .updateQuery(value),
          ),
          const SizedBox(height: CgSpacing.lg),
          if (search.isSearching)
            const Padding(
              padding: EdgeInsets.symmetric(vertical: CgSpacing.lg),
              child: Center(child: CircularProgressIndicator()),
            )
          else if (search.query.isEmpty) ...[
            Text('Recent', style: Theme.of(context).textTheme.titleMedium),
            if (recent.isEmpty)
              const Padding(
                padding: EdgeInsets.symmetric(vertical: CgSpacing.sm),
                child: Text('Your recent destinations will appear here.'),
              )
            else
              ...recent.map(
                (place) => _PlaceTile(
                  place: place,
                  onTap: () => _selectPlace(place),
                ),
              ),
            const SizedBox(height: CgSpacing.md),
            Text('Suggested', style: Theme.of(context).textTheme.titleMedium),
            ...search.suggested.map(
              (place) => _PlaceTile(
                place: place,
                onTap: () => _selectPlace(place),
              ),
            ),
          ] else if (visible.isEmpty)
            const EmptyState(
              title: 'No places found',
              message: 'Try another destination name.',
              icon: Icons.search_off,
            )
          else
            ...visible.map(
              (place) => _PlaceTile(
                place: place,
                onTap: () => _selectPlace(place),
              ),
            ),
        ],
      ),
    );
  }
}

class _PlaceTile extends StatelessWidget {
  const _PlaceTile({required this.place, required this.onTap});

  final PlaceSuggestion place;
  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) {
    return ListTile(
      contentPadding: EdgeInsets.zero,
      leading: const Icon(Icons.place_outlined),
      title: Text(place.name),
      subtitle: Text(place.subtitle),
      onTap: onTap,
    );
  }
}
