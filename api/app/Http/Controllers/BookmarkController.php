<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use App\Models\Homestay;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookmarkController extends Controller
{
    /**
     * Get user's bookmarks.
     */
    public function index(Request $request): JsonResponse
    {
        $bookmarks = $request->user()
            ->bookmarks()
            ->with('homestay')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Add is_bookmarked flag (always true for bookmarks)
        $bookmarks->getCollection()->transform(function ($bookmark) {
            $bookmark->homestay->is_bookmarked = true;
            return $bookmark;
        });

        return response()->json($bookmarks);
    }

    /**
     * Add homestay to bookmarks.
     */
    public function store(Request $request, Homestay $homestay): JsonResponse
    {
        $user = $request->user();

        // Check if already bookmarked
        $exists = $user->bookmarks()->where('homestay_id', $homestay->id)->exists();
        if ($exists) {
            return response()->json([
                'message' => 'Homestay already bookmarked',
            ], 409);
        }

        $bookmark = $user->bookmarks()->create([
            'homestay_id' => $homestay->id,
        ]);

        return response()->json([
            'message' => 'Homestay bookmarked successfully',
            'bookmark' => $bookmark->load('homestay'),
        ], 201);
    }

    /**
     * Remove homestay from bookmarks.
     */
    public function destroy(Request $request, Homestay $homestay): JsonResponse
    {
        $user = $request->user();

        $deleted = $user->bookmarks()->where('homestay_id', $homestay->id)->delete();

        if (!$deleted) {
            return response()->json([
                'message' => 'Bookmark not found',
            ], 404);
        }

        return response()->json([
            'message' => 'Bookmark removed successfully',
        ]);
    }

    /**
     * Toggle bookmark status.
     */
    public function toggle(Request $request, Homestay $homestay): JsonResponse
    {
        $user = $request->user();
        $bookmark = $user->bookmarks()->where('homestay_id', $homestay->id)->first();

        if ($bookmark) {
            $bookmark->delete();
            return response()->json([
                'message' => 'Bookmark removed',
                'is_bookmarked' => false,
            ]);
        }

        $user->bookmarks()->create([
            'homestay_id' => $homestay->id,
        ]);

        return response()->json([
            'message' => 'Bookmark added',
            'is_bookmarked' => true,
        ]);
    }
}
