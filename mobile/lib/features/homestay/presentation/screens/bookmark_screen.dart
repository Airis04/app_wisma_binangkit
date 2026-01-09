import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../../../../models/homestay.dart';
import '../../../../services/bookmark_service.dart';
import '../../../../widgets/homestay_grid_item.dart';

final bookmarksProvider = FutureProvider<List<Homestay>>((ref) async {
  final result = await BookmarkService.getBookmarks();
  if (result['success']) {
    return result['homestays'] as List<Homestay>;
  }
  return [];
});

class BookmarkScreen extends ConsumerWidget {
  const BookmarkScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final bookmarksAsync = ref.watch(bookmarksProvider);

    return Scaffold(
      appBar: AppBar(
        title: const Text('My Bookmarks'),
      ),
      body: bookmarksAsync.when(
        data: (bookmarks) => bookmarks.isEmpty
            ? const Center(child: Text('No bookmarks yet'))
            : GridView.builder(
                padding: const EdgeInsets.all(16),
                gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                  crossAxisCount: 2,
                  childAspectRatio: 0.75,
                  crossAxisSpacing: 16,
                  mainAxisSpacing: 16,
                ),
                itemCount: bookmarks.length,
                itemBuilder: (context, index) {
                  return HomestayGridItem(
                    homestay: bookmarks[index],
                    onTap: () => context.push('/homestay/${bookmarks[index].id}'),
                    onBookmarkTap: () async {
                      await BookmarkService.removeBookmark(bookmarks[index].id);
                      ref.invalidate(bookmarksProvider);
                    },
                  );
                },
              ),
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (_, __) => const Center(child: Text('Error loading bookmarks')),
      ),
    );
  }
}
