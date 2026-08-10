import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/network/dio_provider.dart';
import 'package:citygen_mobile/features/report/data/report_repository.dart';

final reportRepositoryProvider = Provider<ReportRepository>((ref) {
  return ReportRepository(ref.watch(dioProvider));
});
