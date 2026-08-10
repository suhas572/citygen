import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import 'package:citygen_mobile/features/auth/application/auth_controller.dart';

class AuthNetworkImage extends ConsumerWidget {
  const AuthNetworkImage({
    super.key,
    required this.url,
    this.fit = BoxFit.cover,
    this.errorBuilder,
  });

  final String url;
  final BoxFit fit;
  final ImageErrorWidgetBuilder? errorBuilder;

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final token = ref.watch(authControllerProvider).token;

    return Image.network(
      url,
      fit: fit,
      headers: token == null || token.isEmpty
          ? null
          : {'Authorization': 'Bearer $token'},
      errorBuilder: errorBuilder,
    );
  }
}
