import 'package:flutter/foundation.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../features/auth/domain/user.dart';
import '../../services/api_service.dart';

// Auth state class
class AuthState {
  final User? user;
  final bool isAuthenticated;
  final bool isLoading;
  final String? error;

  AuthState({
    this.user,
    this.isAuthenticated = false,
    this.isLoading = false,
    this.error,
  });

  AuthState copyWith({
    User? user,
    bool? isAuthenticated,
    bool? isLoading,
    String? error,
  }) {
    return AuthState(
      user: user ?? this.user,
      isAuthenticated: isAuthenticated ?? this.isAuthenticated,
      isLoading: isLoading ?? this.isLoading,
      error: error,
    );
  }
}

// Auth state notifier
class AuthNotifier extends StateNotifier<AsyncValue<AuthState>> {
  AuthNotifier() : super(const AsyncValue.loading()) {
    _initialize();
  }

  Future<void> _initialize() async {
    try {
      final token = await ApiService.getToken();
      debugPrint('Auth init - Token exists: ${token != null}');

      if (token != null && token.isNotEmpty) {
        // Token exists, verify with server
        final response = await ApiService.get('/user', withAuth: true);
        debugPrint('Auth init - User response: ${response['success']}');
        debugPrint('Auth init - Response data: ${response['data']}');

        if (response['success'] && response['data'] != null) {
          try {
            final user = User.fromJson(response['data']);
            state = AsyncValue.data(
              AuthState(user: user, isAuthenticated: true),
            );
            debugPrint('Auth init - User authenticated: ${user.name}');
            return;
          } catch (parseError) {
            debugPrint('Auth init - Parse error: $parseError');
            // Continue to unauthenticated state
          }
        }

        // Token invalid or parse error, remove it
        await ApiService.removeToken();
        debugPrint('Auth init - Token invalid or parse failed, removed');
      }

      // No valid token
      state = AsyncValue.data(AuthState(isAuthenticated: false));
      debugPrint('Auth init - Not authenticated');
    } catch (e) {
      debugPrint('Auth init error: $e');
      // Don't remove token on network error, might just be temporary
      state = AsyncValue.data(AuthState(isAuthenticated: false));
    }
  }

  // Force re-check authentication (useful after page refresh)
  Future<void> checkAuth() async {
    await _initialize();
  }

  Future<bool> login({required String email, required String password}) async {
    // Set loading state safely
    final currentState = state.valueOrNull ?? AuthState();
    state = AsyncValue.data(
      currentState.copyWith(isLoading: true, error: null),
    );

    try {
      final response = await ApiService.post('/login', {
        'email': email,
        'password': password,
      });

      if (response['success']) {
        final data = response['data'];
        final token = data['token'] as String?;
        if (token != null) {
          await ApiService.saveToken(token);
        }

        final user = User.fromJson(data['user']);
        state = AsyncValue.data(
          AuthState(user: user, isAuthenticated: true, isLoading: false),
        );
        return true;
      } else {
        state = AsyncValue.data(
          AuthState(
            isLoading: false,
            error: response['message'] ?? 'Login failed',
          ),
        );
        return false;
      }
    } catch (e) {
      state = AsyncValue.data(AuthState(isLoading: false, error: e.toString()));
      return false;
    }
  }

  Future<bool> register({
    required String name,
    required String email,
    required String password,
    required String passwordConfirmation,
  }) async {
    // Set loading state safely
    final currentState = state.valueOrNull ?? AuthState();
    state = AsyncValue.data(
      currentState.copyWith(isLoading: true, error: null),
    );

    try {
      final response = await ApiService.post('/register', {
        'name': name,
        'email': email,
        'password': password,
        'password_confirmation': passwordConfirmation,
      });

      if (response['success']) {
        // Don't auto-login after register - just return success
        // User needs to login manually to verify their credentials
        state = AsyncValue.data(
          AuthState(
            isLoading: false,
            isAuthenticated: false, // Not authenticated yet
          ),
        );
        return true;
      } else {
        state = AsyncValue.data(
          AuthState(
            isLoading: false,
            error: response['message'] ?? 'Registration failed',
          ),
        );
        return false;
      }
    } catch (e) {
      state = AsyncValue.data(AuthState(isLoading: false, error: e.toString()));
      return false;
    }
  }

  Future<void> logout() async {
    await ApiService.post('/logout', {}, withAuth: true);
    await ApiService.removeToken();
    state = AsyncValue.data(AuthState(isAuthenticated: false));
  }

  void clearError() {
    state = AsyncValue.data(state.value!.copyWith(error: null));
  }
}

// Providers
final authStateProvider =
    StateNotifierProvider<AuthNotifier, AsyncValue<AuthState>>((ref) {
      return AuthNotifier();
    });

final isAuthenticatedProvider = Provider<bool>((ref) {
  return ref.watch(authStateProvider).valueOrNull?.isAuthenticated ?? false;
});

final currentUserProvider = Provider<User?>((ref) {
  return ref.watch(authStateProvider).valueOrNull?.user;
});
