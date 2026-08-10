import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/features/auth/application/auth_controller.dart';

class PhoneOtpScreen extends ConsumerStatefulWidget {
  const PhoneOtpScreen({super.key});

  @override
  ConsumerState<PhoneOtpScreen> createState() => _PhoneOtpScreenState();
}

class _PhoneOtpScreenState extends ConsumerState<PhoneOtpScreen> {
  final _phoneController = TextEditingController(text: '+1');
  final _codeController = TextEditingController();
  bool _codeSent = false;

  @override
  void dispose() {
    _phoneController.dispose();
    _codeController.dispose();
    super.dispose();
  }

  Future<void> _requestCode() async {
    final phone = _phoneController.text.trim();
    if (!phone.startsWith('+') || phone.length < 10) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Enter phone in international format, e.g. +14155550123')),
      );
      return;
    }

    final success = await ref
        .read(authControllerProvider.notifier)
        .requestOtp(phone);

    if (!mounted) return;

    if (success) {
      setState(() => _codeSent = true);
      ScaffoldMessenger.of(
        context,
      ).showSnackBar(const SnackBar(content: Text('Verification code sent.')));
    } else {
      final message = ref.read(authControllerProvider).errorMessage;
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text(message ?? 'Could not send code.')),
      );
    }
  }

  Future<void> _verifyCode() async {
    final success = await ref
        .read(authControllerProvider.notifier)
        .verifyOtp(
          phone: _phoneController.text.trim(),
          code: _codeController.text.trim(),
        );

    if (!mounted) return;

    if (success) {
      context.go('/');
    } else {
      final message = ref.read(authControllerProvider).errorMessage;
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text(message ?? 'Verification failed.')),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    final auth = ref.watch(authControllerProvider);
    final colors = context.cgColors;

    return Scaffold(
      appBar: AppBar(title: const Text('Phone sign in')),
      body: ListView(
        padding: const EdgeInsets.all(CgSpacing.lg),
        children: [
          Text(
            'We will text you a one-time code. No password needed.',
            style: Theme.of(
              context,
            ).textTheme.bodyMedium?.copyWith(color: colors.textSecondary),
          ),
          const SizedBox(height: CgSpacing.lg),
          TextField(
            key: const Key('phone-input'),
            controller: _phoneController,
            keyboardType: TextInputType.phone,
            enabled: !_codeSent,
            decoration: const InputDecoration(
              labelText: 'Phone number',
              hintText: '+14155550123',
              border: OutlineInputBorder(),
            ),
          ),
          if (_codeSent) ...[
            const SizedBox(height: CgSpacing.md),
            TextField(
              key: const Key('otp-input'),
              controller: _codeController,
              keyboardType: TextInputType.number,
              maxLength: 6,
              decoration: const InputDecoration(
                labelText: 'Verification code',
                border: OutlineInputBorder(),
              ),
            ),
          ],
          const SizedBox(height: CgSpacing.lg),
          if (!_codeSent)
            PrimaryButton(
              label: 'Send code',
              isLoading: auth.isLoading,
              onPressed: auth.isLoading ? null : _requestCode,
            )
          else ...[
            PrimaryButton(
              label: 'Verify and continue',
              isLoading: auth.isLoading,
              onPressed: auth.isLoading ? null : _verifyCode,
            ),
            const SizedBox(height: CgSpacing.sm),
            TextButton(
              onPressed: auth.isLoading
                  ? null
                  : () => setState(() => _codeSent = false),
              child: const Text('Change phone number'),
            ),
          ],
        ],
      ),
    );
  }
}
