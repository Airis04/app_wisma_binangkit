import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'auth_provider.dart';

/// A widget that wraps protected screens and shows a loading indicator
/// while auth state is being initialized (e.g., after page refresh).
class AuthGuard extends ConsumerWidget {
  final Widget child;
  final Widget? loadingWidget;

  const AuthGuard({
    super.key,
    required this.child,
    this.loadingWidget,
  });

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final authState = ref.watch(authStateProvider);

    // Show loading while auth is initializing
    if (authState.isLoading) {
      return loadingWidget ??
          const Scaffold(
            body: Center(
              child: CircularProgressIndicator(),
            ),
          );
    }

    return child;
  }
}
