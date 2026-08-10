import 'package:flutter/material.dart';

import '../../core/design/design.dart';

/// Phase 1 smoke gallery — not the citizen product home (that is Phase 2).
class DesignGalleryApp extends StatefulWidget {
  const DesignGalleryApp({super.key});

  @override
  State<DesignGalleryApp> createState() => _DesignGalleryAppState();
}

class _DesignGalleryAppState extends State<DesignGalleryApp> {
  ThemeMode _mode = ThemeMode.light;

  void _toggleTheme() {
    setState(() {
      _mode = _mode == ThemeMode.light ? ThemeMode.dark : ThemeMode.light;
    });
  }

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'CityGen',
      debugShowCheckedModeBanner: false,
      theme: CgTheme.light(),
      darkTheme: CgTheme.dark(),
      themeMode: _mode,
      home: _DesignGalleryBody(
        isDark: _mode == ThemeMode.dark,
        onToggleTheme: _toggleTheme,
      ),
    );
  }
}

class _DesignGalleryBody extends StatelessWidget {
  const _DesignGalleryBody({required this.isDark, required this.onToggleTheme});

  final bool isDark;
  final VoidCallback onToggleTheme;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    return Scaffold(
      body: DecoratedBox(
        decoration: BoxDecoration(
          gradient: LinearGradient(
            begin: Alignment.topLeft,
            end: Alignment.bottomRight,
            colors: [colors.background, colors.backgroundGradientEnd],
          ),
        ),
        child: SafeArea(
          child: ListView(
            padding: const EdgeInsets.all(CgSpacing.lg),
            children: [
              Row(
                children: [
                  Expanded(
                    child: Text(
                      'CityGen',
                      style: Theme.of(context).textTheme.displaySmall,
                    ),
                  ),
                  CgIconButton(
                    icon: isDark
                        ? Icons.light_mode_outlined
                        : Icons.dark_mode_outlined,
                    tooltip: isDark ? 'Light mode' : 'Dark mode',
                    onPressed: onToggleTheme,
                  ),
                ],
              ),
              const SizedBox(height: CgSpacing.xxs),
              Text(
                'Design system · SEE · REPORT · GO SAFER',
                style: Theme.of(
                  context,
                ).textTheme.bodyMedium?.copyWith(color: colors.textSecondary),
              ),
              const SizedBox(height: CgSpacing.lg),
              const CgSearchBar(readOnly: true),
              const SizedBox(height: CgSpacing.lg),
              Text('Actions', style: Theme.of(context).textTheme.titleLarge),
              const SizedBox(height: CgSpacing.sm),
              PrimaryButton(label: 'Report', onPressed: () {}),
              const SizedBox(height: CgSpacing.xs),
              SecondaryButton(label: 'Keep fastest', onPressed: () {}),
              const SizedBox(height: CgSpacing.lg),
              Text('Badges', style: Theme.of(context).textTheme.titleLarge),
              const SizedBox(height: CgSpacing.sm),
              const Wrap(
                spacing: CgSpacing.xs,
                runSpacing: CgSpacing.xs,
                children: [
                  HazardBadge(label: 'Pothole'),
                  SeverityBadge(severity: CgSeverity.critical),
                  SeverityBadge(severity: CgSeverity.high),
                  SeverityBadge(severity: CgSeverity.medium),
                  SeverityBadge(severity: CgSeverity.low),
                ],
              ),
              const SizedBox(height: CgSpacing.sm),
              const VerificationBadge(
                state: CgVerificationState.communityConfirmed,
                confirmations: 14,
              ),
              const SizedBox(height: CgSpacing.xs),
              const TrustBadge(tier: CgTrustTier.trusted),
              const SizedBox(height: CgSpacing.lg),
              Text('Markers', style: Theme.of(context).textTheme.titleLarge),
              const SizedBox(height: CgSpacing.sm),
              const Row(
                children: [
                  ReportMarker(
                    iconKey: 'pothole',
                    severity: CgSeverity.high,
                    status: CgReportMarkerStatus.confirmed,
                  ),
                  SizedBox(width: CgSpacing.md),
                  ReportMarker(iconKey: 'flood', severity: CgSeverity.critical),
                  SizedBox(width: CgSpacing.md),
                  ReportMarker(
                    iconKey: 'garbage',
                    severity: CgSeverity.low,
                    status: CgReportMarkerStatus.resolved,
                  ),
                  SizedBox(width: CgSpacing.md),
                  MarkerCluster(count: 12),
                ],
              ),
              const SizedBox(height: CgSpacing.lg),
              Text(
                'Report preview',
                style: Theme.of(context).textTheme.titleLarge,
              ),
              const SizedBox(height: CgSpacing.sm),
              ReportCard(
                category: 'Pothole',
                severity: CgSeverity.high,
                timeAgo: '18 min ago',
                distanceLabel: '250 m away',
                confirmations: 12,
                onStillThere: () {},
                onView: () {},
              ),
              const SizedBox(height: CgSpacing.lg),
              Text(
                'Safer route',
                style: Theme.of(context).textTheme.titleLarge,
              ),
              const SizedBox(height: CgSpacing.sm),
              SaferRouteCard(
                hazardsAvoided: 2,
                extraMinutes: 3,
                onUseSafer: () {},
                onKeepFastest: () {},
              ),
              const SizedBox(height: CgSpacing.lg),
              const NavigationInstructionCard(
                instruction: 'Turn right onto Lake Road',
                distanceLabel: '200 m',
                etaLabel: '12 min',
              ),
              const SizedBox(height: CgSpacing.lg),
              Text('Profile', style: Theme.of(context).textTheme.titleLarge),
              const SizedBox(height: CgSpacing.sm),
              const Row(
                children: [
                  UserAvatar(name: 'Ravi'),
                  SizedBox(width: CgSpacing.sm),
                  Expanded(
                    child: XPProgress(
                      levelName: 'Guardian',
                      levelNumber: 4,
                      currentXp: 1240,
                      xpToNext: 260,
                      progress: 0.8,
                    ),
                  ),
                ],
              ),
              const SizedBox(height: CgSpacing.lg),
              Text('States', style: Theme.of(context).textTheme.titleLarge),
              const EmptyState(
                title: 'No reports nearby',
                message:
                    'When something needs attention, it will show up on your map.',
              ),
              ErrorState(
                title: 'Couldn’t load reports',
                message: 'Check your connection and try again.',
                onRetry: () {},
              ),
              const LoadingState(message: 'Finding hazards nearby…'),
              const SizedBox(height: CgSpacing.xl),
              Text(
                'Phase 1 gallery only — citizen map prototype is Phase 2.',
                style: Theme.of(context).textTheme.bodySmall,
                textAlign: TextAlign.center,
              ),
            ],
          ),
        ),
      ),
    );
  }
}
