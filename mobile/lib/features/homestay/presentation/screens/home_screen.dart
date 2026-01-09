import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../../../../models/homestay.dart';
import '../../../../services/homestay_service.dart';
import '../../../../widgets/homestay_card.dart';
import '../../../../widgets/homestay_list_tile.dart';
import '../../../../widgets/category_chip.dart';
import '../../../../shared/providers/bookmark_provider.dart';
import '../../../../shared/providers/auth_provider.dart';

// Providers untuk HomeScreen
final featuredProvider = FutureProvider<List<Homestay>>((ref) async {
  final result = await HomestayService.getFeatured();
  if (result['success']) {
    return result['homestays'] as List<Homestay>;
  }
  return [];
});

final homestaysProvider = FutureProvider.family<List<Homestay>, String>((
  ref,
  category,
) async {
  final result = await HomestayService.getByCategory(category);
  if (result['success']) {
    return result['homestays'] as List<Homestay>;
  }
  return [];
});

final selectedCategoryProvider = StateProvider<String>((ref) => 'recommended');

class HomeScreen extends ConsumerStatefulWidget {
  const HomeScreen({super.key});

  @override
  ConsumerState<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends ConsumerState<HomeScreen> {
  @override
  void initState() {
    super.initState();
    // Load bookmarks when home screen loads
    WidgetsBinding.instance.addPostFrameCallback((_) {
      ref.read(bookmarkProvider.notifier).loadBookmarks();
    });
  }

  @override
  Widget build(BuildContext context) {
    final featuredAsync = ref.watch(featuredProvider);
    final selectedCategory = ref.watch(selectedCategoryProvider);
    final homestaysAsync = ref.watch(homestaysProvider(selectedCategory));
    final bookmarkState = ref.watch(bookmarkProvider);
    final user = ref.watch(currentUserProvider);

    return Scaffold(
      body: SafeArea(
        child: SingleChildScrollView(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              // Header
              Padding(
                padding: const EdgeInsets.all(20),
                child: Row(
                  children: [
                    CircleAvatar(
                      radius: 24,
                      backgroundColor: Theme.of(
                        context,
                      ).primaryColor.withValues(alpha: 0.1),
                      backgroundImage: user?.avatar != null
                          ? NetworkImage(user!.avatar!)
                          : null,
                      child: user?.avatar == null
                          ? Icon(
                              Icons.person,
                              color: Theme.of(context).primaryColor,
                            )
                          : null,
                    ),
                    const SizedBox(width: 12),
                    Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          'Hello, ${user?.name ?? 'User'}!',
                          style: TextStyle(
                            fontSize: 14,
                            color: Colors.grey.shade600,
                          ),
                        ),
                        const Text(
                          'Find your homestay',
                          style: TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                      ],
                    ),
                    const Spacer(),
                    // Bookmark icon with badge
                    Stack(
                      children: [
                        IconButton(
                          icon: const Icon(Icons.bookmark_border),
                          onPressed: () => context.push('/bookmarks'),
                        ),
                        if (bookmarkState.bookmarkedIds.isNotEmpty)
                          Positioned(
                            right: 8,
                            top: 8,
                            child: Container(
                              padding: const EdgeInsets.all(4),
                              decoration: BoxDecoration(
                                color: Theme.of(context).primaryColor,
                                shape: BoxShape.circle,
                              ),
                              child: Text(
                                '${bookmarkState.bookmarkedIds.length}',
                                style: const TextStyle(
                                  color: Colors.white,
                                  fontSize: 10,
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                            ),
                          ),
                      ],
                    ),
                  ],
                ),
              ),

              // Search Bar - now navigates to search screen
              Padding(
                padding: const EdgeInsets.symmetric(horizontal: 20),
                child: GestureDetector(
                  onTap: () => context.push('/search'),
                  child: Container(
                    padding: const EdgeInsets.symmetric(
                      horizontal: 16,
                      vertical: 14,
                    ),
                    decoration: BoxDecoration(
                      color: Colors.grey.shade100,
                      borderRadius: BorderRadius.circular(12),
                    ),
                    child: Row(
                      children: [
                        Icon(Icons.search, color: Colors.grey.shade600),
                        const SizedBox(width: 12),
                        Text(
                          'Search homestays...',
                          style: TextStyle(color: Colors.grey.shade600),
                        ),
                        const Spacer(),
                        Icon(Icons.tune, color: Theme.of(context).primaryColor),
                      ],
                    ),
                  ),
                ),
              ),

              const SizedBox(height: 24),

              // Featured Hotels
              Padding(
                padding: const EdgeInsets.symmetric(horizontal: 20),
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    const Text(
                      'Featured Hotels',
                      style: TextStyle(
                        fontSize: 18,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                    TextButton(
                      onPressed: () => context.push('/homestays/featured'),
                      child: Text(
                        'See All',
                        style: TextStyle(color: Theme.of(context).primaryColor),
                      ),
                    ),
                  ],
                ),
              ),

              const SizedBox(height: 12),

              // Featured Carousel
              SizedBox(
                height: 200,
                child: featuredAsync.when(
                  data: (homestays) => ListView.builder(
                    scrollDirection: Axis.horizontal,
                    padding: const EdgeInsets.symmetric(horizontal: 20),
                    itemCount: homestays.length,
                    itemBuilder: (context, index) {
                      final homestay = homestays[index];
                      final isBookmarked = bookmarkState.bookmarkedIds.contains(
                        homestay.id,
                      );
                      return Padding(
                        padding: const EdgeInsets.only(right: 16),
                        child: HomestayCard(
                          homestay: homestay,
                          onTap: () => context.push('/homestay/${homestay.id}'),
                          onBookmarkTap: () {
                            ref
                                .read(bookmarkProvider.notifier)
                                .toggleBookmark(homestay.id);
                          },
                          isBookmarked: isBookmarked,
                        ),
                      );
                    },
                  ),
                  loading: () =>
                      const Center(child: CircularProgressIndicator()),
                  error: (_, __) =>
                      const Center(child: Text('Error loading featured')),
                ),
              ),

              const SizedBox(height: 24),

              // Category Chips
              CategoryChipList(
                categories: const ['Recommended', 'Popular', 'Trending'],
                selectedCategory: selectedCategory.replaceFirst(
                  selectedCategory[0],
                  selectedCategory[0].toUpperCase(),
                ),
                onCategorySelected: (category) {
                  ref.read(selectedCategoryProvider.notifier).state = category
                      .toLowerCase();
                },
              ),

              const SizedBox(height: 16),

              // Homestay List
              Padding(
                padding: const EdgeInsets.symmetric(horizontal: 20),
                child: homestaysAsync.when(
                  data: (homestays) => Column(
                    children: homestays.take(5).map((homestay) {
                      final isBookmarked = bookmarkState.bookmarkedIds.contains(
                        homestay.id,
                      );
                      return Padding(
                        padding: const EdgeInsets.only(bottom: 12),
                        child: HomestayListTile(
                          homestay: homestay,
                          onTap: () => context.push('/homestay/${homestay.id}'),
                          onBookmarkTap: () {
                            ref
                                .read(bookmarkProvider.notifier)
                                .toggleBookmark(homestay.id);
                          },
                          isBookmarked: isBookmarked,
                        ),
                      );
                    }).toList(),
                  ),
                  loading: () =>
                      const Center(child: CircularProgressIndicator()),
                  error: (_, __) =>
                      const Center(child: Text('Error loading homestays')),
                ),
              ),

              const SizedBox(height: 20),
            ],
          ),
        ),
      ),
    );
  }
}
