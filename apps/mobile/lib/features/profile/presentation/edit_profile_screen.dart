import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

import 'package:citygen_mobile/core/design/design.dart';
import 'package:citygen_mobile/features/profile/application/profile_controller.dart';

class EditProfileScreen extends ConsumerStatefulWidget {
  const EditProfileScreen({super.key});

  @override
  ConsumerState<EditProfileScreen> createState() => _EditProfileScreenState();
}

class _EditProfileScreenState extends ConsumerState<EditProfileScreen> {
  final _formKey = GlobalKey<FormState>();
  final _nameController = TextEditingController();
  final _displayNameController = TextEditingController();
  final _bioController = TextEditingController();
  final _homeCityController = TextEditingController();
  bool _isSaving = false;
  bool _initialized = false;

  @override
  void dispose() {
    _nameController.dispose();
    _displayNameController.dispose();
    _bioController.dispose();
    _homeCityController.dispose();
    super.dispose();
  }

  void _initializeFromSnapshot() {
    final snapshot = ref.read(profileControllerProvider).value;
    if (snapshot == null || _initialized) return;

    _nameController.text = snapshot.account.name;
    _displayNameController.text = snapshot.account.profile.displayName;
    _bioController.text = snapshot.account.profile.bio ?? '';
    _homeCityController.text = snapshot.account.profile.homeCity ?? '';
    _initialized = true;
  }

  Future<void> _save() async {
    if (!_formKey.currentState!.validate()) return;

    setState(() => _isSaving = true);

    final success = await ref
        .read(profileControllerProvider.notifier)
        .updateProfile(
          name: _nameController.text.trim(),
          displayName: _displayNameController.text.trim(),
          bio: _bioController.text.trim().isEmpty
              ? null
              : _bioController.text.trim(),
          homeCity: _homeCityController.text.trim().isEmpty
              ? null
              : _homeCityController.text.trim(),
        );

    if (!mounted) return;
    setState(() => _isSaving = false);

    if (success) {
      context.pop();
      return;
    }

    final error = ref.read(profileControllerProvider).error;
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(content: Text(error?.toString() ?? 'Could not save profile.')),
    );
  }

  @override
  Widget build(BuildContext context) {
    final profileState = ref.watch(profileControllerProvider);
    _initializeFromSnapshot();

    if (!_initialized && profileState.isLoading) {
      return const Scaffold(
        body: Center(child: CircularProgressIndicator()),
      );
    }

    return Scaffold(
      appBar: AppBar(title: const Text('Edit profile')),
      body: ListView(
        padding: const EdgeInsets.all(CgSpacing.lg),
        children: [
          Form(
            key: _formKey,
            child: Column(
              children: [
                TextFormField(
                  controller: _displayNameController,
                  decoration: const InputDecoration(
                    labelText: 'Display name',
                    border: OutlineInputBorder(),
                  ),
                  validator: (value) {
                    if (value == null || value.trim().isEmpty) {
                      return 'Enter a display name';
                    }
                    return null;
                  },
                ),
                const SizedBox(height: CgSpacing.md),
                TextFormField(
                  controller: _nameController,
                  decoration: const InputDecoration(
                    labelText: 'Account name',
                    border: OutlineInputBorder(),
                  ),
                  validator: (value) {
                    if (value == null || value.trim().isEmpty) {
                      return 'Enter your name';
                    }
                    return null;
                  },
                ),
                const SizedBox(height: CgSpacing.md),
                TextFormField(
                  controller: _homeCityController,
                  decoration: const InputDecoration(
                    labelText: 'Home city (optional)',
                    border: OutlineInputBorder(),
                  ),
                ),
                const SizedBox(height: CgSpacing.md),
                TextFormField(
                  controller: _bioController,
                  maxLines: 3,
                  maxLength: 280,
                  decoration: const InputDecoration(
                    labelText: 'Short bio (optional)',
                    border: OutlineInputBorder(),
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: CgSpacing.lg),
          PrimaryButton(
            label: 'Save changes',
            isLoading: _isSaving,
            onPressed: _isSaving ? null : _save,
          ),
        ],
      ),
    );
  }
}
