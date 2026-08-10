import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/network/dio_provider.dart';
import 'package:citygen_mobile/features/navigation/data/navigation_repository.dart';

final navigationRepositoryProvider = Provider<NavigationRepository>((ref) {
  return NavigationRepository(ref.watch(dioProvider));
});
