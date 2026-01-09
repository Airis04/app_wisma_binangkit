import 'dart:ui';

// API Configuration
class ApiConstants {
  // For Chrome/Web testing, use localhost
  // For Android emulator, use 'http://10.0.2.2:8000/api'
  // For physical device, use ngrok URL or local IP
  static const String baseUrl = 'https://semiacetic-unvaliantly-gerda.ngrok-free.dev/api';
  
  // Endpoints
  static const String register = '/register';
  static const String login = '/login';
  static const String logout = '/logout';
  static const String user = '/user';
  static const String updateProfile = '/user/profile';
}

// App Colors - Green theme based on design
class AppColors {
  static const int _primaryValue = 0xFF1BAC4B;
  
  static const primaryColor = Color(_primaryValue);
  static const primaryLight = Color(0xFF4CAF50);
  static const primaryDark = Color(0xFF0D8A3D);
  
  static const backgroundColor = Color(0xFFFFFFFF);
  static const surfaceColor = Color(0xFFF5F5F5);
  static const textPrimary = Color(0xFF212121);
  static const textSecondary = Color(0xFF757575);
  static const textHint = Color(0xFFBDBDBD);
  static const dividerColor = Color(0xFFE0E0E0);
  static const errorColor = Color(0xFFE53935);
}
