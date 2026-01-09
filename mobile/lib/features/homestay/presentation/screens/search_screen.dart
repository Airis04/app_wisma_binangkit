import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../../../../models/homestay.dart';
import '../../../../services/homestay_service.dart';
import '../../../../widgets/homestay_list_tile.dart';
import '../../../../shared/providers/bookmark_provider.dart';

final searchQueryProvider = StateProvider<String>((ref) => '');

final searchResultsProvider = FutureProvider<List<Homestay>>((ref) async {
  final query = ref.watch(searchQueryProvider);
  
  final result = await HomestayService.getHomestays(
    search: query.isNotEmpty ? query : null,
  );
  
  if (result['success']) {
    return result['homestays'] as List<Homestay>;
  }
  return [];
});

class SearchScreen extends ConsumerStatefulWidget {
  const SearchScreen({super.key});

  @override
  ConsumerState<SearchScreen> createState() => _SearchScreenState();
}

class _SearchScreenState extends ConsumerState<SearchScreen> {
  final _searchController = TextEditingController();
  final _focusNode = FocusNode();

  @override
  void initState() {
    super.initState();
    // Auto focus search field
    WidgetsBinding.instance.addPostFrameCallback((_) {
      _focusNode.requestFocus();
    });
  }

  @override
  void dispose() {
    _searchController.dispose();
    _focusNode.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final searchResults = ref.watch(searchResultsProvider);
    final bookmarkState = ref.watch(bookmarkProvider);

    final bool canGoBack = context.canPop();
    
    return Scaffold(
      appBar: AppBar(
        automaticallyImplyLeading: false,
        leading: canGoBack ? IconButton(
          icon: const Icon(Icons.arrow_back),
          onPressed: () => context.pop(),
        ) : null,
        title: TextField(
          controller: _searchController,
          focusNode: _focusNode,
          decoration: InputDecoration(
            hintText: 'Search homestays...',
            border: InputBorder.none,
            hintStyle: TextStyle(color: Colors.grey.shade500),
          ),
          onChanged: (value) {
            ref.read(searchQueryProvider.notifier).state = value;
          },
          onSubmitted: (value) {
            ref.read(searchQueryProvider.notifier).state = value;
          },
        ),
        actions: [
          if (_searchController.text.isNotEmpty)
            IconButton(
              icon: const Icon(Icons.clear),
              onPressed: () {
                _searchController.clear();
                ref.read(searchQueryProvider.notifier).state = '';
              },
            ),
        ],
      ),
      body: Column(
        children: [
          const SizedBox(height: 16),

          // Results
          Expanded(
            child: searchResults.when(
              data: (homestays) => homestays.isEmpty
                  ? const Center(child: Text('No results found'))
                  : ListView.builder(
                      padding: const EdgeInsets.symmetric(horizontal: 16),
                      itemCount: homestays.length,
                      itemBuilder: (context, index) {
                        final homestay = homestays[index];
                        final isBookmarked = bookmarkState.bookmarkedIds.contains(homestay.id);
                        return Padding(
                          padding: const EdgeInsets.only(bottom: 12),
                          child: HomestayListTile(
                            homestay: homestay,
                            onTap: () => context.push('/homestay/${homestay.id}'),
                            onBookmarkTap: () {
                              ref.read(bookmarkProvider.notifier).toggleBookmark(homestay.id);
                            },
                            isBookmarked: isBookmarked,
                          ),
                        );
                      },
                    ),
              loading: () => const Center(child: CircularProgressIndicator()),
              error: (_, __) => const Center(child: Text('Error loading results')),
            ),
          ),
        ],
      ),
    );
  }
}

