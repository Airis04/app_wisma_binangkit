import 'dart:io';
import '../models/user.dart';
import 'api_service.dart';

class AuthService {
  // Register
  static Future<Map<String, dynamic>> register({
    required String name,
    required String email,
    required String password,
    required String passwordConfirmation,
  }) async {
    final response = await ApiService.post('/register', {
      'name': name,
      'email': email,
      'password': password,
      'password_confirmation': passwordConfirmation,
    });
    
    if (response['success']) {
      final data = response['data'];
      await ApiService.saveToken(data['token']);
      return {
        'success': true,
        'user': User.fromJson(data['user']),
        'token': data['token'],
      };
    }
    
    return response;
  }
  
  // Login
  static Future<Map<String, dynamic>> login({
    required String email,
    required String password,
  }) async {
    final response = await ApiService.post('/login', {
      'email': email,
      'password': password,
    });
    
    if (response['success']) {
      final data = response['data'];
      await ApiService.saveToken(data['token']);
      return {
        'success': true,
        'user': User.fromJson(data['user']),
        'token': data['token'],
      };
    }
    
    return response;
  }
  
  // Logout
  static Future<Map<String, dynamic>> logout() async {
    final response = await ApiService.post('/logout', {}, withAuth: true);
    await ApiService.removeToken();
    return response;
  }
  
  // Get current user
  static Future<Map<String, dynamic>> getUser() async {
    final response = await ApiService.get('/user');
    
    if (response['success']) {
      final data = response['data'];
      return {
        'success': true,
        'user': User.fromJson(data['user']),
      };
    }
    
    return response;
  }
  
  // Update profile
  static Future<Map<String, dynamic>> updateProfile({
    String? name,
    String? nickname,
    String? phone,
    String? gender,
    String? dateOfBirth,
    File? avatar,
  }) async {
    final fields = <String, String>{};
    
    if (name != null) fields['name'] = name;
    if (nickname != null) fields['nickname'] = nickname;
    if (phone != null) fields['phone'] = phone;
    if (gender != null) fields['gender'] = gender;
    if (dateOfBirth != null) fields['date_of_birth'] = dateOfBirth;
    
    final response = await ApiService.postMultipart(
      '/user/profile',
      fields,
      file: avatar,
      fileField: 'avatar',
    );
    
    if (response['success']) {
      final data = response['data'];
      return {
        'success': true,
        'user': User.fromJson(data['user']),
      };
    }
    
    return response;
  }
  
  // Check if user is logged in
  static Future<bool> isLoggedIn() async {
    final token = await ApiService.getToken();
    return token != null;
  }
}
