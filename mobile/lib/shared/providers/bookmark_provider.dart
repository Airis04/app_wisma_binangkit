import 'package:flutter/foundation.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../services/api_service.dart';
import '../../../models/homestay.dart';

class BookmarkState {
  final List<Homestay> bookmarks;
  final Set<int> bookmarkedIds;
  final bool isLoading;
  final String? error;

  BookmarkState({
    this.bookmarks = const [],
    this.bookmarkedIds = const {},
    this.isLoading = false,
    this.error,
  });

  BookmarkState copyWith({
    List<Homestay>? bookmarks,
    Set<int>? bookmarkedIds,
    bool? isLoading,
    String? error,
  }) {
    return BookmarkState(
      bookmarks: bookmarks ?? this.bookmarks,
      bookmarkedIds: bookmarkedIds ?? this.bookmarkedIds,
      isLoading: isLoading ?? this.isLoading,
      error: error,
    );
  }
}

class BookmarkNotifier extends StateNotifier<BookmarkState> {
  BookmarkNotifier() : super(BookmarkState());

  Future<void> loadBookmarks() async {
    state = state.copyWith(isLoading: true, error: null);

    try {
      final response = await ApiService.get('/bookmarks', withAuth: true);
      debugPrint('Bookmarks response: $response');

      if (response['success']) {
        // API returns paginated data with 'data' containing the items
        final responseData = response['data'];
        List<dynamic> bookmarkData;
        
        // Handle both paginated and non-paginated responses
        if (responseData is Map && responseData.containsKey('data')) {
          bookmarkData = responseData['data'] as List;
        } else if (responseData is List) {
          bookmarkData = responseData;
        } else {
          bookmarkData = [];
        }
        
        final bookmarks = <Homestay>[];
        for (var item in bookmarkData) {
          if (item['homestay'] != null) {
            bookmarks.add(Homestay.fromJson(item['homestay']));
          }
        }
        
        final bookmarkedIds = bookmarks.map((h) => h.id).toSet();

        state = state.copyWith(
          bookmarks: bookmarks,
          bookmarkedIds: bookmarkedIds,
          isLoading: false,
        );
        debugPrint('Loaded ${bookmarks.length} bookmarks, IDs: $bookmarkedIds');
      } else {
        state = state.copyWith(
          isLoading: false,
          error: response['message'] ?? 'Failed to load bookmarks',
        );
      }
    } catch (e) {
      debugPrint('Error loading bookmarks: $e');
      state = state.copyWith(
        isLoading: false,
        error: e.toString(),
      );
    }
  }

  Future<bool> toggleBookmark(int homestayId) async {
    debugPrint('Toggling bookmark for homestay: $homestayId');
    try {
      final response = await ApiService.post('/bookmarks/$homestayId/toggle', {}, withAuth: true);
      debugPrint('Toggle response: $response');

      if (response['success']) {
        // Response structure: {success: true, data: {message: '...', is_bookmarked: true/false}}
        final data = response['data'];
        final isBookmarked = data['is_bookmarked'] == true;
        
        debugPrint('Is bookmarked after toggle: $isBookmarked');
        
        if (isBookmarked) {
          state = state.copyWith(
            bookmarkedIds: {...state.bookmarkedIds, homestayId},
          );
        } else {
          final newIds = Set<int>.from(state.bookmarkedIds);
          newIds.remove(homestayId);
          state = state.copyWith(bookmarkedIds: newIds);
        }
        
        // Reload bookmarks to get fresh data
        await loadBookmarks();
        return true;
      } else {
        debugPrint('Toggle failed: ${response['message']}');
      }
      return false;
    } catch (e) {
      debugPrint('Error toggling bookmark: $e');
      return false;
    }
  }

  bool isBookmarked(int homestayId) {
    return state.bookmarkedIds.contains(homestayId);
  }
}

final bookmarkProvider = StateNotifierProvider<BookmarkNotifier, BookmarkState>((ref) {
  return BookmarkNotifier();
});

