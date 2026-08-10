import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/shared/mock/models.dart';
import 'package:citygen_mobile/shared/mock/providers.dart';

class DestinationSearchScreen extends ConsumerStatefulWidget {
  const DestinationSearchScreen({super.key});

  @override
  ConsumerState<DestinationSearchScreen> createState() =>
      _DestinationSearchScreenState();
}

class _DestinationSearchScreenState
    extends ConsumerState<DestinationSearchScreen> {
  final _controller = TextEditingController();
  String _query = '';

  @override
  void dispose() {
    _controller.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final places = ref.watch(placesProvider);
    final recent = ref.watch(recentPlacesProvider);
    final filtered = _query.isEmpty
        ? <PlaceSuggestion>[]
        : places
              .where((p) => p.name.toLowerCase().contains(_query.toLowerCase()))
              .toList();

    return Scaffold(
      appBar: AppBar(title: const Text('Where are you going?')),
      body: ListView(
        padding: const EdgeInsets.all(CgSpacing.lg),
        children: [
          CgSearchBar(
            controller: _controller,
            onChanged: (value) => setState(() => _query = value),
          ),
          const SizedBox(height: CgSpacing.lg),
          if (_query.isEmpty) ...[
            Text('Recent', style: Theme.of(context).textTheme.titleMedium),
            ...recent.map((place) => _PlaceTile(place: place)),
            const SizedBox(height: CgSpacing.md),
            Text('Suggested', style: Theme.of(context).textTheme.titleMedium),
            ...places.map((place) => _PlaceTile(place: place)),
          ] else if (filtered.isEmpty)
            const EmptyState(
              title: 'No places found',
              message: 'Try another destination name.',
              icon: Icons.search_off,
            )
          else
            ...filtered.map((place) => _PlaceTile(place: place)),
        ],
      ),
    );
  }
}

class _PlaceTile extends StatelessWidget {
  const _PlaceTile({required this.place});

  final PlaceSuggestion place;

  @override
  Widget build(BuildContext context) {
    return ListTile(
      contentPadding: EdgeInsets.zero,
      leading: const Icon(Icons.place_outlined),
      title: Text(place.name),
      subtitle: Text(place.subtitle),
      onTap: () => context.push('/routes', extra: place),
    );
  }
}
