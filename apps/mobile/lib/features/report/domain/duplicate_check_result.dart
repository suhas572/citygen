import 'package:citygen_mobile/features/report/domain/report_submission.dart';

class DuplicateCheckResult {
  const DuplicateCheckResult({
    required this.hasDuplicates,
    required this.candidates,
    this.aiDuplicateRisk,
  });

  final bool hasDuplicates;
  final List<SubmittedReport> candidates;
  final int? aiDuplicateRisk;
}
