import 'package:flutter/foundation.dart';
import 'package:go_router/go_router.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../features/auth/presentation/screens/login_screen.dart';
import '../features/auth/presentation/screens/register_screen.dart';
import '../features/auth/presentation/screens/fill_profile_screen.dart';
import '../features/auth/presentation/screens/forgot_password_screen.dart';
import '../features/onboarding/presentation/screens/splash_screen.dart';
import '../features/onboarding/presentation/screens/onboarding_screen.dart';
import '../features/onboarding/presentation/screens/welcome_screen.dart';
import '../features/homestay/presentation/screens/main_screen.dart';
import '../features/homestay/presentation/screens/homestay_detail_screen.dart';
import '../features/homestay/presentation/screens/search_screen.dart';
import '../features/homestay/presentation/screens/bookmarks_screen.dart';
import '../features/homestay/presentation/screens/featured_homestays_screen.dart';
import '../features/booking/presentation/screens/select_date_screen.dart';
import '../features/booking/presentation/screens/payment_screen.dart';
import '../features/booking/presentation/screens/booking_success_screen.dart';
import '../features/booking/presentation/screens/my_bookings_screen.dart';
import '../features/profile/presentation/screens/edit_profile_screen.dart';
import '../features/profile/presentation/screens/notification_screen.dart';
import '../features/profile/presentation/screens/security_screen.dart';
import '../features/profile/presentation/screens/help_screen.dart';
import '../features/profile/presentation/screens/payment_methods_screen.dart';
import '../shared/providers/auth_provider.dart';
import '../shared/providers/auth_guard.dart';

final routerProvider = Provider<GoRouter>((ref) {
  // Watch auth state - only for checking if authenticated, not for redirects
  final authState = ref.watch(authStateProvider);
  final isLoggedIn = authState.valueOrNull?.isAuthenticated ?? false;
  final isLoading = authState.isLoading;

  debugPrint('Router rebuild - isLoggedIn: $isLoggedIn, isLoading: $isLoading');

  return GoRouter(
    initialLocation: '/splash',
    redirect: (context, state) {
      final currentLocation = state.matchedLocation;

      // Allow these routes without auth check - no redirect at all
      final publicRoutes = [
        '/splash',
        '/onboarding',
        '/welcome',
        '/login',
        '/register',
        '/forgot-password',
        '/booking/success',
      ];

      // Check if current route is public
      final isPublicRoute = publicRoutes.contains(currentLocation);

      // Check for Midtrans callback parameters
      final uri = state.uri;
      final fullPath = uri.toString();
      final hasPaymentParams =
          uri.queryParameters.containsKey('order_id') ||
          uri.queryParameters.containsKey('transaction_status') ||
          uri.queryParameters.containsKey('status_code') ||
          fullPath.contains('order_id=') ||
          fullPath.contains('transaction_status=');

      // Allow access to success page when coming from Midtrans
      if (hasPaymentParams) {
        return '/booking/success';
      }

      // NEVER redirect if already on a public route
      if (isPublicRoute) {
        return null;
      }

      // If auth is still loading, DON'T redirect anywhere
      // This prevents losing the current location during page refresh
      // The page will stay where it is and re-render when auth completes
      if (isLoading) {
        debugPrint('Router - auth loading, staying at: $currentLocation');
        return null; // Stay on current location
      }

      // Redirect to welcome if not authenticated and trying to access protected route
      if (!isLoggedIn) {
        debugPrint('Router redirect - not logged in, going to welcome');
        return '/welcome';
      }

      return null;
    },
    routes: [
      // Splash screen (initial)
      GoRoute(
        path: '/splash',
        name: 'splash',
        builder: (context, state) => const SplashScreen(),
      ),

      // Onboarding
      GoRoute(
        path: '/onboarding',
        name: 'onboarding',
        builder: (context, state) => const OnboardingScreen(),
      ),

      // Welcome
      GoRoute(
        path: '/welcome',
        name: 'welcome',
        builder: (context, state) => const WelcomeScreen(),
      ),

      // Auth routes
      GoRoute(
        path: '/login',
        name: 'login',
        builder: (context, state) => const LoginScreen(),
      ),
      GoRoute(
        path: '/register',
        name: 'register',
        builder: (context, state) => const RegisterScreen(),
      ),
      GoRoute(
        path: '/fill-profile',
        name: 'fill-profile',
        builder: (context, state) => const FillProfileScreen(),
      ),

      // Main app routes
      GoRoute(
        path: '/',
        name: 'home',
        builder: (context, state) => const MainScreen(),
      ),

      // Search
      GoRoute(
        path: '/search',
        name: 'search',
        builder: (context, state) => const SearchScreen(),
      ),

      // Bookmarks
      GoRoute(
        path: '/bookmarks',
        name: 'bookmarks',
        builder: (context, state) => const BookmarksScreen(),
      ),

      // Featured homestays
      GoRoute(
        path: '/homestays/featured',
        name: 'featured-homestays',
        builder: (context, state) => const FeaturedHomestaysScreen(),
      ),

      // Homestay detail
      GoRoute(
        path: '/homestay/:id',
        name: 'homestay-detail',
        builder: (context, state) {
          final id = int.parse(state.pathParameters['id']!);
          return HomestayDetailScreen(homestayId: id);
        },
      ),

      // Booking routes
      GoRoute(
        path: '/booking/select-date/:homestayId',
        name: 'select-date',
        builder: (context, state) {
          final homestayId = int.parse(state.pathParameters['homestayId']!);
          return SelectDateScreen(homestayId: homestayId);
        },
      ),
      GoRoute(
        path: '/booking/payment/:bookingId',
        name: 'payment',
        builder: (context, state) {
          final bookingId = int.parse(state.pathParameters['bookingId']!);
          return PaymentScreen(bookingId: bookingId);
        },
      ),
      GoRoute(
        path: '/booking/success',
        name: 'booking-success',
        builder: (context, state) => const BookingSuccessScreen(),
      ),
      GoRoute(
        path: '/my-bookings',
        name: 'my-bookings',
        builder: (context, state) => const AuthGuard(child: MyBookingsScreen()),
      ),

      // Profile routes
      GoRoute(
        path: '/profile/edit',
        name: 'edit-profile',
        builder: (context, state) => const EditProfileScreen(),
      ),
      GoRoute(
        path: '/profile/notifications',
        name: 'notifications',
        builder: (context, state) => const NotificationScreen(),
      ),
      GoRoute(
        path: '/profile/security',
        name: 'security',
        builder: (context, state) => const SecurityScreen(),
      ),
      GoRoute(
        path: '/profile/help',
        name: 'help',
        builder: (context, state) => const HelpScreen(),
      ),
      GoRoute(
        path: '/profile/payment-methods',
        name: 'payment-methods',
        builder: (context, state) => const PaymentMethodsScreen(),
      ),
      GoRoute(
        path: '/forgot-password',
        name: 'forgot-password',
        builder: (context, state) => const ForgotPasswordScreen(),
      ),
    ],
    errorBuilder: (context, state) {
      // Handle 404 or route errors - redirect to home
      debugPrint('Router error: ${state.error}');
      return const MainScreen();
    },
  );
});
