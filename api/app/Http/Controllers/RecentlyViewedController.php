<?php

namespace App\Http\Controllers;

use App\Models\RecentlyViewed;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RecentlyViewedController extends Controller
{
    /**
     * Get user's recently viewed homestays.
     */
    public function index(Request $request): JsonResponse
    {
        $recentlyViewed = $request->user()
            ->recentlyViewed()
            ->with('homestay')
            ->orderBy('viewed_at', 'desc')
            ->limit(20)
            ->get();

        $user = $request->user();
        $recentlyViewed->transform(function ($item) use ($user) {
            $item->homestay->is_bookmarked = $item->homestay->isBookmarkedBy($user);
            return $item;
        });

        return response()->json([
            'recently_viewed' => $recentlyViewed,
        ]);
    }

    /**
     * Clear all recently viewed.
     */
    public function clear(Request $request): JsonResponse
    {
        $request->user()->recentlyViewed()->delete();

        return response()->json([
            'message' => 'Recently viewed cleared',
        ]);
    }
}
