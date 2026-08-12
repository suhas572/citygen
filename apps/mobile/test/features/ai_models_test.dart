import 'package:flutter_test/flutter_test.dart';

import 'package:citygen_mobile/features/ai/domain/ai_models.dart';

void main() {
  test('CategorySuggestion parses confidence and matched terms', () {
    final suggestion = CategorySuggestion.fromJson({
      'category_slug': 'pothole',
      'category_name': 'Pothole',
      'confidence': 0.75,
      'explanation': 'Matched keywords in your description.',
      'matched_terms': ['pothole', 'road'],
    });

    expect(suggestion.categorySlug, 'pothole');
    expect(suggestion.confidence, 0.75);
    expect(suggestion.matchedTerms, ['pothole', 'road']);
  });
}
