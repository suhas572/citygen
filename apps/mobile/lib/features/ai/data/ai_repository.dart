import 'package:dio/dio.dart';

import 'package:citygen_mobile/features/ai/domain/ai_models.dart';

class AiRepository {
  AiRepository(this._dio);

  final Dio _dio;

  Future<CategorySuggestion?> suggestCategory(String description) async {
    final response = await _dio.post<Map<String, dynamic>>(
      '/ai/category-suggestion',
      data: {'description': description},
    );

    final suggestion = response.data?['data']?['suggestion'];

    if (suggestion is! Map<String, dynamic>) {
      return null;
    }

    return CategorySuggestion.fromJson(suggestion);
  }
}
