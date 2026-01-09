import '../models/homestay.dart';
import 'api_service.dart';

class HomestayService {
  // Get all homestays with optional filters
  static Future<Map<String, dynamic>> getHomestays({
    String? category,
    bool? featured,
    String? search,
    int page = 1,
    int perPage = 10,
  }) async {
    String endpoint = '/homestays?page=$page&per_page=$perPage';
    
    if (category != null) endpoint += '&category=$category';
    if (featured == true) endpoint += '&featured=true';
    if (search != null && search.isNotEmpty) endpoint += '&search=$search';
    
    final response = await ApiService.get(endpoint, withAuth: true);
    
    if (response['success']) {
      final data = response['data'];
      final List<Homestay> homestays = (data['data'] as List)
          .map((json) => Homestay.fromJson(json))
          .toList();
      
      return {
        'success': true,
        'homestays': homestays,
        'currentPage': data['current_page'],
        'lastPage': data['last_page'],
        'total': data['total'],
      };
    }
    
    return response;
  }

  // Get featured homestays
  static Future<Map<String, dynamic>> getFeatured() async {
    final response = await ApiService.get('/homestays/featured', withAuth: true);
    
    if (response['success']) {
      final data = response['data'];
      final List<Homestay> homestays = (data['homestays'] as List)
          .map((json) => Homestay.fromJson(json))
          .toList();
      
      return {
        'success': true,
        'homestays': homestays,
      };
    }
    
    return response;
  }

  // Get homestays by category
  static Future<Map<String, dynamic>> getByCategory(String category, {int page = 1}) async {
    final response = await ApiService.get('/homestays/category/$category?page=$page', withAuth: true);
    
    if (response['success']) {
      final data = response['data'];
      final List<Homestay> homestays = (data['data'] as List)
          .map((json) => Homestay.fromJson(json))
          .toList();
      
      return {
        'success': true,
        'homestays': homestays,
        'currentPage': data['current_page'],
        'lastPage': data['last_page'],
      };
    }
    
    return response;
  }

  // Get homestay detail
  static Future<Map<String, dynamic>> getDetail(int id) async {
    final response = await ApiService.get('/homestays/$id', withAuth: true);
    
    if (response['success']) {
      final data = response['data'];
      return {
        'success': true,
        'homestay': Homestay.fromJson(data['homestay']),
      };
    }
    
    return response;
  }
}
