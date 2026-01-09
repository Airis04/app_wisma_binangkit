import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../../../../shared/providers/bookmark_provider.dart';
import '../../../../widgets/homestay_list_tile.dart';

class BookmarksScreen extends ConsumerStatefulWidget {
  const BookmarksScreen({super.key});

  @override
  ConsumerState<BookmarksScreen> createState() => _BookmarksScreenState();
}

class _BookmarksScreenState extends ConsumerState<BookmarksScreen> {
  @override
  void initState() {
    super.initState();
    // Refresh bookmarks when screen loads
    WidgetsBinding.instance.addPostFrameCallback((_) {
      ref.read(bookmarkProvider.notifier).loadBookmarks();
    });
  }

  @override
  Widget build(BuildContext context) {
    final bookmarkState = ref.watch(bookmarkProvider);

    return Scaffold(
      appBar: AppBar(
        leading: IconButton(
          icon: const Icon(Icons.arrow_back),
          onPressed: () => context.pop(),
        ),
        title: const Text('My Bookmarks'),
      ),
      body: bookmarkState.isLoading
          ? const Center(child: CircularProgressIndicator())
          : bookmarkState.bookmarks.isEmpty
              ? _buildEmptyState()
              : RefreshIndicator(
                  onRefresh: () async {
                    await ref.read(bookmarkProvider.notifier).loadBookmarks();
                  },
                  child: ListView.builder(
                    padding: const EdgeInsets.all(20),
                    itemCount: bookmarkState.bookmarks.length,
                    itemBuilder: (context, index) {
                      final homestay = bookmarkState.bookmarks[index];
                      return Padding(
                        padding: const EdgeInsets.only(bottom: 12),
                        child: HomestayListTile(
                          homestay: homestay,
                          onTap: () => context.push('/homestay/${homestay.id}'),
                          onBookmarkTap: () async {
                            await ref.read(bookmarkProvider.notifier).toggleBookmark(homestay.id);
                          },
                          isBookmarked: true,
                        ),
                      );
                    },
                  ),
                ),
    );
  }

  Widget _buildEmptyState() {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Icon(
            Icons.bookmark_border,
            size: 80,
            color: Colors.grey.shade300,
          ),
          const SizedBox(height: 16),
          Text(
            'No bookmarks yet',
            style: TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.w600,
              color: Colors.grey.shade600,
            ),
          ),
          const SizedBox(height: 8),
          Text(
            'Save your favorite homestays here',
            style: TextStyle(
              fontSize: 14,
              color: Colors.grey.shade500,
            ),
          ),
          const SizedBox(height: 24),
          ElevatedButton(
            onPressed: () => context.pop(),
            style: ElevatedButton.styleFrom(
              padding: const EdgeInsets.symmetric(horizontal: 32, vertical: 12),
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(24),
              ),
            ),
            child: const Text('Explore Homestays'),
          ),
        ],
      ),
    );
  }
}
