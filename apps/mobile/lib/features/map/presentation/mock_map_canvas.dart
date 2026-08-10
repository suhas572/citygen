import 'package:flutter/material.dart';

import 'package:citygen_mobile/core/design/tokens/cg_colors.dart';

/// Stylized mock city map — used when no Google Maps API key is configured.
class MockMapCanvas extends StatelessWidget {
  const MockMapCanvas({super.key, required this.child});

  final Widget child;

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;
    return CustomPaint(painter: _MockMapPainter(colors), child: child);
  }
}

class _MockMapPainter extends CustomPainter {
  _MockMapPainter(this.colors);

  final CgColors colors;

  @override
  void paint(Canvas canvas, Size size) {
    final bg = Paint()
      ..shader = LinearGradient(
        begin: Alignment.topLeft,
        end: Alignment.bottomRight,
        colors: [
          Color.lerp(colors.background, const Color(0xFFD7E4EC), 0.55)!,
          Color.lerp(
            colors.backgroundGradientEnd,
            const Color(0xFFC9D9E4),
            0.4,
          )!,
        ],
      ).createShader(Offset.zero & size);
    canvas.drawRect(Offset.zero & size, bg);

    final park = Paint()
      ..color = const Color(0xFFB7D7C3).withValues(alpha: 0.55);
    canvas.drawRRect(
      RRect.fromRectAndRadius(
        Rect.fromLTWH(
          size.width * 0.08,
          size.height * 0.12,
          size.width * 0.28,
          size.height * 0.18,
        ),
        const Radius.circular(24),
      ),
      park,
    );
    canvas.drawRRect(
      RRect.fromRectAndRadius(
        Rect.fromLTWH(
          size.width * 0.62,
          size.height * 0.58,
          size.width * 0.26,
          size.height * 0.2,
        ),
        const Radius.circular(24),
      ),
      park,
    );

    final water = Paint()
      ..color = const Color(0xFF8EC5E8).withValues(alpha: 0.45);
    canvas.drawOval(
      Rect.fromLTWH(
        size.width * 0.55,
        size.height * 0.16,
        size.width * 0.32,
        size.height * 0.14,
      ),
      water,
    );

    final road = Paint()
      ..color = const Color(0xFFF4F7F9)
      ..strokeWidth = 14
      ..style = PaintingStyle.stroke
      ..strokeCap = StrokeCap.round;
    final roadEdge = Paint()
      ..color = const Color(0xFF94A3B8).withValues(alpha: 0.35)
      ..strokeWidth = 16
      ..style = PaintingStyle.stroke
      ..strokeCap = StrokeCap.round;

    void street(Offset a, Offset b) {
      canvas.drawLine(a, b, roadEdge);
      canvas.drawLine(a, b, road);
    }

    street(
      Offset(0, size.height * 0.35),
      Offset(size.width, size.height * 0.42),
    );
    street(
      Offset(0, size.height * 0.62),
      Offset(size.width, size.height * 0.55),
    );
    street(
      Offset(size.width * 0.28, 0),
      Offset(size.width * 0.34, size.height),
    );
    street(
      Offset(size.width * 0.68, 0),
      Offset(size.width * 0.58, size.height),
    );
    street(
      Offset(size.width * 0.1, size.height * 0.8),
      Offset(size.width * 0.9, size.height * 0.22),
    );

    final block = Paint()..color = colors.surface.withValues(alpha: 0.55);
    for (var i = 0; i < 5; i++) {
      for (var j = 0; j < 4; j++) {
        final rect = Rect.fromLTWH(
          size.width * (0.12 + i * 0.16),
          size.height * (0.2 + j * 0.16),
          size.width * 0.08,
          size.height * 0.06,
        );
        canvas.drawRRect(
          RRect.fromRectAndRadius(rect, const Radius.circular(6)),
          block,
        );
      }
    }
  }

  @override
  bool shouldRepaint(covariant _MockMapPainter oldDelegate) => false;
}

/// Maps normalized 0–1 coords into the canvas.
Offset mapPoint(Size size, double lat, double lng) {
  return Offset(lng * size.width, lat * size.height);
}
