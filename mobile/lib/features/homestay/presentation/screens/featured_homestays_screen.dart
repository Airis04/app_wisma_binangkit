import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../../models/homestay.dart';
import '../../../../services/homestay_service.dart';
import '../../../../widgets/homestay_list_tile.dart';
import '../../../../shared/providers/bookmark_provider.dart';

final allFeaturedProvider = FutureProvider<List<Homestay>>((ref) async {
  final result = await HomestayService.getFeatured();
  if (result['success']) {
    return result['homestays'] as List<Homestay>;
  }
  return [];
});

class FeaturedHomestaysScreen extends ConsumerWidget {
  const FeaturedHomestaysScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final homestaysAsync = ref.watch(allFeaturedProvider);
    final bookmarkState = ref.watch(bookmarkProvider);

    return Scaffold(
      appBar: AppBar(title: const Text('Featured Hotels')),
      body: homestaysAsync.when(
        data: (homestays) {
          if (homestays.isEmpty) {
            return const Center(child: Text('No featured homestays available'));
          }

          return RefreshIndicator(
            onRefresh: () async {
              ref.invalidate(allFeaturedProvider);
            },
            child: ListView.builder(
              padding: const EdgeInsets.all(20),
              itemCount: homestays.length,
              itemBuilder: (context, index) {
                final homestay = homestays[index];
                final isBookmarked = bookmarkState.bookmarkedIds.contains(
                  homestay.id,
                );

                return Padding(
                  padding: const EdgeInsets.only(bottom: 16),
                  child: HomestayListTile(
                    homestay: homestay,
                    isBookmarked: isBookmarked,
                    onBookmarkTap: () {
                      ref
                          .read(bookmarkProvider.notifier)
                          .toggleBookmark(homestay.id);
                    },
                  ),
                );
              },
            ),
          );
        },
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (error, stack) => Center(
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const Icon(Icons.error_outline, size: 48, color: Colors.grey),
              const SizedBox(height: 16),
              Text('Failed to load featured hotels'),
              const SizedBox(height: 8),
              ElevatedButton(
                onPressed: () => ref.invalidate(allFeaturedProvider),
                child: const Text('Retry'),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
