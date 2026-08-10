import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/core/network/dio_provider.dart';
import 'package:citygen_mobile/features/report/data/category_repository.dart';
import 'package:citygen_mobile/shared/mock/mock_city.dart';
import 'package:citygen_mobile/shared/mock/models.dart';

final categoryRepositoryProvider = Provider<CategoryRepository>((ref) {
  return CategoryRepository(ref.watch(dioProvider));
});

class CategoriesController extends AsyncNotifier<List<ReportCategory>> {
  @override
  Future<List<ReportCategory>> build() async {
    return _load();
  }

  Future<void> refresh() async {
    state = const AsyncLoading();
    state = await AsyncValue.guard(_load);
  }

  Future<List<ReportCategory>> _load() async {
    try {
      return await ref.read(categoryRepositoryProvider).fetchCategories();
    } on DioException {
      return List.unmodifiable(MockCity.categories);
    }
  }
}

final categoriesControllerProvider =
    AsyncNotifierProvider<CategoriesController, List<ReportCategory>>(
      CategoriesController.new,
    );
