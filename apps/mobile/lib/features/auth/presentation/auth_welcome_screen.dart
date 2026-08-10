import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';

import 'package:citygen_mobile/core/design/design.dart';

class AuthWelcomeScreen extends StatelessWidget {
  const AuthWelcomeScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final colors = context.cgColors;

    return Scaffold(
      body: SafeArea(
        child: Padding(
          padding: const EdgeInsets.all(CgSpacing.lg),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Spacer(),
              Text(
                'CityGen',
                style: Theme.of(context).textTheme.displaySmall?.copyWith(
                  color: colors.primary,
                  fontWeight: FontWeight.w700,
                ),
              ),
              const SizedBox(height: CgSpacing.sm),
              Text(
                'See what is happening. Report problems. Go safer.',
                style: Theme.of(context).textTheme.headlineSmall,
              ),
              const SizedBox(height: CgSpacing.md),
              Text(
                'Sign in to report hazards, verify community updates, and save your impact.',
                style: Theme.of(
                  context,
                ).textTheme.bodyLarge?.copyWith(color: colors.textSecondary),
              ),
              const Spacer(),
              PrimaryButton(
                label: 'Sign in',
                onPressed: () => context.push('/auth/sign-in'),
              ),
              const SizedBox(height: CgSpacing.sm),
              SecondaryButton(
                label: 'Create account',
                onPressed: () => context.push('/auth/sign-up'),
              ),
              const SizedBox(height: CgSpacing.sm),
              TextButton(
                onPressed: () => context.push('/auth/phone'),
                child: const Text('Continue with phone'),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
