import 'package:dio/dio.dart';

import 'package:citygen_mobile/shared/mock/models.dart';

class CategoryRepository {
  CategoryRepository(this._dio);

  final Dio _dio;

  Future<List<ReportCategory>> fetchCategories() async {
    final response = await _dio.get<Map<String, dynamic>>('/categories');
    final data = response.data?['data'] as List<dynamic>? ?? [];

    return data
        .map(
          (item) => ReportCategory.fromJson(item as Map<String, dynamic>),
        )
        .toList();
  }
}
