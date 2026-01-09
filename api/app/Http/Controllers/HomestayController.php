<?php

namespace App\Http\Controllers;

use App\Models\Homestay;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HomestayController extends Controller
{
    /**
     * Get list of homestays with optional filters.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Homestay::query();

        // Filter by category
        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        // Filter featured only
        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }

        // Search by name or location
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Order by
        $orderBy = $request->get('order_by', 'created_at');
        $orderDir = $request->get('order_dir', 'desc');
        $query->orderBy($orderBy, $orderDir);

        // Pagination
        $perPage = $request->get('per_page', 10);
        $homestays = $query->paginate($perPage);

        // Add is_bookmarked flag for authenticated users
        $user = $request->user();
        $homestays->getCollection()->transform(function ($homestay) use ($user) {
            $homestay->is_bookmarked = $homestay->isBookmarkedBy($user);
            return $homestay;
        });

        return response()->json($homestays);
    }

    /**
     * Get featured homestays for homepage.
     */
    public function featured(Request $request): JsonResponse
    {
        $homestays = Homestay::where('is_featured', true)
            ->orderBy('rating', 'desc')
            ->limit(10)
            ->get();

        $user = $request->user();
        $homestays->transform(function ($homestay) use ($user) {
            $homestay->is_bookmarked = $homestay->isBookmarkedBy($user);
            return $homestay;
        });

        return response()->json([
            'homestays' => $homestays,
        ]);
    }

    /**
     * Get homestay detail.
     */
    public function show(Request $request, Homestay $homestay): JsonResponse
    {
        $user = $request->user();
        
        // Load related data with eager loading
        $homestay->load([
            'images' => function ($query) {
                $query->orderBy('sort_order');
            },
            'facilities',
            'details',
            'reviews' => function ($query) {
                $query->with('user:id,name')->latest()->limit(10);
            },
        ]);

        // Add bookmark status
        $homestay->is_bookmarked = $homestay->isBookmarkedBy($user);
        
        // Record recently viewed if user is authenticated
        if ($user) {
            $user->recentlyViewed()->updateOrCreate(
                ['homestay_id' => $homestay->id],
                ['viewed_at' => now()]
            );
        }

        return response()->json([
            'homestay' => $homestay,
        ]);
    }

    /**
     * Get homestays by category.
     */
    public function byCategory(Request $request, string $category): JsonResponse
    {
        $homestays = Homestay::where('category', $category)
            ->orderBy('rating', 'desc')
            ->paginate(10);

        $user = $request->user();
        $homestays->getCollection()->transform(function ($homestay) use ($user) {
            $homestay->is_bookmarked = $homestay->isBookmarkedBy($user);
            return $homestay;
        });

        return response()->json($homestays);
    }
}
