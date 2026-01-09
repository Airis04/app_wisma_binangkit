import '../models/homestay.dart';
import 'api_service.dart';

class BookmarkService {
  // Get user's bookmarks
  static Future<Map<String, dynamic>> getBookmarks({int page = 1}) async {
    final response = await ApiService.get(
      '/bookmarks?page=$page',
      withAuth: true,
    );

    if (response['success']) {
      final data = response['data'];
      final List<Homestay> homestays = (data['data'] as List)
          .map((json) => Homestay.fromJson(json['homestay']))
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

  // Add bookmark
  static Future<Map<String, dynamic>> addBookmark(int homestayId) async {
    final response = await ApiService.post(
      '/bookmarks/$homestayId',
      {},
      withAuth: true,
    );
    return response;
  }

  // Remove bookmark
  static Future<Map<String, dynamic>> removeBookmark(int homestayId) async {
    try {
      final response = await ApiService.delete(
        '/bookmarks/$homestayId',
        withAuth: true,
      );
      return response;
    } catch (e) {
      return {'success': false, 'message': 'Failed to remove bookmark'};
    }
  }

  // Toggle bookmark
  static Future<Map<String, dynamic>> toggleBookmark(int homestayId) async {
    final response = await ApiService.post(
      '/bookmarks/$homestayId/toggle',
      {},
      withAuth: true,
    );

    // API returns: {"message": "...", "is_bookmarked": true/false}
    return {
      'success': true,
      'isBookmarked': response['is_bookmarked'] ?? false,
      'message': response['message'] ?? 'Bookmark updated',
    };
  }
}
