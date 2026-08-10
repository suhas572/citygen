import 'package:flutter/material.dart';

import '../tokens/cg_colors.dart';
import '../tokens/cg_enums.dart';
import '../tokens/cg_spacing.dart';

/// Map marker visual — category glyph + severity ring + status pip.
class ReportMarker extends StatelessWidget {
  const ReportMarker({
    super.key,
    required this.iconKey,
    required this.severity,
    this.status = CgReportMarkerStatus.active,
    this.selected = false,
    this.size = CgSizing.marker,
  });

  final String iconKey;
  final CgSeverity severity;
  final CgReportMarkerStatus status;
  final bool selected;
  final double size;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    final severityColor = switch (severity) {
      CgSeverity.critical => colors.criticalHazard,
      CgSeverity.high => colors.highHazard,
      CgSeverity.medium => colors.mediumHazard,
      CgSeverity.low => colors.lowHazard,
    };
    final ringWidth = switch (severity) {
      CgSeverity.critical => 3.5,
      CgSeverity.high => 3.0,
      CgSeverity.medium => 2.0,
      CgSeverity.low => 1.5,
    };
    final opacity = status == CgReportMarkerStatus.resolved ? 0.5 : 1.0;
    final dim = selected ? size * 1.15 : size;

    return Semantics(
      label: 'Report marker $iconKey, ${severity.name}, ${status.name}',
      child: Opacity(
        opacity: opacity,
        child: SizedBox(
          width: dim + 8,
          height: dim + 8,
          child: Stack(
            alignment: Alignment.center,
            children: [
              Container(
                width: dim,
                height: dim,
                decoration: BoxDecoration(
                  color: colors.surfaceElevated,
                  shape: BoxShape.circle,
                  border: Border.all(color: severityColor, width: ringWidth),
                  boxShadow: [
                    BoxShadow(
                      color: colors.scrim,
                      blurRadius: 8,
                      offset: const Offset(0, 2),
                    ),
                    BoxShadow(
                      color: colors.surfaceElevated.withValues(alpha: 0.9),
                      blurRadius: 0,
                      spreadRadius: 1,
                    ),
                  ],
                ),
                child: Icon(
                  iconForKey(iconKey),
                  size: dim * 0.45,
                  color: colors.secondary,
                ),
              ),
              if (status == CgReportMarkerStatus.confirmed)
                Positioned(
                  right: 0,
                  bottom: 0,
                  child: Container(
                    padding: const EdgeInsets.all(2),
                    decoration: BoxDecoration(
                      color: colors.verified,
                      shape: BoxShape.circle,
                      border: Border.all(
                        color: colors.surfaceElevated,
                        width: 2,
                      ),
                    ),
                    child: Icon(
                      Icons.check,
                      size: 10,
                      color: colors.textInverse,
                    ),
                  ),
                ),
              if (severity == CgSeverity.critical)
                Positioned(
                  top: 0,
                  child: Container(
                    width: 8,
                    height: 8,
                    decoration: BoxDecoration(
                      color: severityColor,
                      shape: BoxShape.circle,
                      border: Border.all(
                        color: colors.surfaceElevated,
                        width: 1.5,
                      ),
                    ),
                  ),
                ),
            ],
          ),
        ),
      ),
    );
  }

  static IconData iconForKey(String key) {
    switch (key) {
      case 'pothole':
      case 'road_hazard':
      case 'road_damage':
        return Icons.edit_road_outlined;
      case 'accident':
      case 'traffic_hazard':
        return Icons.car_crash_outlined;
      case 'flood':
      case 'flooding':
      case 'waterlogging':
        return Icons.water_drop_outlined;
      case 'garbage':
      case 'illegal_dumping':
        return Icons.delete_outline;
      case 'streetlight':
        return Icons.lightbulb_outline;
      case 'fire':
        return Icons.local_fire_department_outlined;
      case 'tree':
      case 'fallen_tree':
      case 'obstruction':
        return Icons.park_outlined;
      case 'event':
      case 'public_event':
        return Icons.event_outlined;
      case 'construction':
        return Icons.construction_outlined;
      case 'sewage':
      case 'water_leakage':
        return Icons.opacity_outlined;
      case 'public_safety':
        return Icons.shield_outlined;
      default:
        return Icons.place_outlined;
    }
  }
}

class MarkerCluster extends StatelessWidget {
  const MarkerCluster({super.key, required this.count, this.size = 44});

  final int count;
  final double size;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    return Semantics(
      label: '$count reports',
      child: Container(
        width: size,
        height: size,
        alignment: Alignment.center,
        decoration: BoxDecoration(
          color: colors.secondary,
          shape: BoxShape.circle,
          border: Border.all(color: colors.surfaceElevated, width: 2),
          boxShadow: [
            BoxShadow(
              color: colors.scrim,
              blurRadius: 8,
              offset: const Offset(0, 2),
            ),
          ],
        ),
        child: Text(
          count > 99 ? '99+' : '$count',
          style: Theme.of(
            context,
          ).textTheme.labelMedium?.copyWith(color: colors.textInverse),
        ),
      ),
    );
  }
}
