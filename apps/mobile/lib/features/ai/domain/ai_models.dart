class CategorySuggestion {
  const CategorySuggestion({
    required this.categorySlug,
    required this.categoryName,
    required this.confidence,
    this.explanation,
    this.matchedTerms = const [],
  });

  final String categorySlug;
  final String categoryName;
  final double confidence;
  final String? explanation;
  final List<String> matchedTerms;

  factory CategorySuggestion.fromJson(Map<String, dynamic> json) {
    return CategorySuggestion(
      categorySlug: json['category_slug'] as String? ?? '',
      categoryName: json['category_name'] as String? ?? '',
      confidence: (json['confidence'] as num?)?.toDouble() ?? 0,
      explanation: json['explanation'] as String?,
      matchedTerms: (json['matched_terms'] as List<dynamic>? ?? [])
          .map((item) => item as String)
          .toList(growable: false),
    );
  }
}
