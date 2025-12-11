<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewApiController extends Controller
{
    /**
     * Display a listing of reviews with relationships.
     */
    public function index(Request $request)
    {
        $query = Review::with(['product', 'user']);

        // Filter by product
        if ($request->has('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        // Filter approved reviews only
        if ($request->has('approved')) {
            $query->where('is_approved', $request->boolean('approved'));
        }

        // Filter by rating
        if ($request->has('rating')) {
            $query->where('rating', $request->rating);
        }

        // Filter by user
        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $perPage = $request->get('per_page', 15);
        $reviews = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $reviews->items(),
            'pagination' => [
                'current_page' => $reviews->currentPage(),
                'last_page' => $reviews->lastPage(),
                'per_page' => $reviews->perPage(),
                'total' => $reviews->total(),
            ]
        ]);
    }

    /**
     * Store a newly created review.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // If user is authenticated, use their info
        if (Auth::check()) {
            $validated['user_id'] = Auth::id();
            $validated['name'] = Auth::user()->name;
            $validated['email'] = Auth::user()->email;
        }

        // Auto-approve if user is authenticated, otherwise require admin approval
        $validated['is_approved'] = Auth::check();

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('reviews', 'public');
        }

        $review = Review::create($validated);
        $review->load(['product', 'user']);

        return response()->json([
            'success' => true,
            'message' => 'Review submitted successfully' . (Auth::check() ? '' : '. It will be visible after admin approval.'),
            'data' => $review
        ], 201);
    }

    /**
     * Display the specified review with relationships.
     */
    public function show($id)
    {
        $review = Review::with(['product', 'user'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $review
        ]);
    }

    /**
     * Update the specified review.
     */
    public function update(Request $request, Review $review)
    {
        // Only allow users to update their own reviews or admins
        if (Auth::check() && $review->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to update this review'
            ], 403);
        }

        $validated = $request->validate([
            'rating' => 'sometimes|required|integer|min:1|max:5',
            'comment' => 'sometimes|required|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_approved' => 'sometimes|boolean',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($review->image && \Storage::disk('public')->exists($review->image)) {
                \Storage::disk('public')->delete($review->image);
            }
            $validated['image'] = $request->file('image')->store('reviews', 'public');
        }

        // Only admins can change approval status
        if (!Auth::user()->isAdmin() && isset($validated['is_approved'])) {
            unset($validated['is_approved']);
        }

        $review->update($validated);
        $review->load(['product', 'user']);

        return response()->json([
            'success' => true,
            'message' => 'Review updated successfully',
            'data' => $review
        ]);
    }

    /**
     * Remove the specified review.
     */
    public function destroy(Review $review)
    {
        // Only allow users to delete their own reviews or admins
        if (Auth::check() && $review->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to delete this review'
            ], 403);
        }

        // Delete image if exists
        if ($review->image && \Storage::disk('public')->exists($review->image)) {
            \Storage::disk('public')->delete($review->image);
        }

        $review->delete();

        return response()->json([
            'success' => true,
            'message' => 'Review deleted successfully'
        ]);
    }

    /**
     * Approve a review (admin only).
     */
    public function approve(Review $review)
    {
        $review->update(['is_approved' => true]);
        $review->load(['product', 'user']);

        return response()->json([
            'success' => true,
            'message' => 'Review approved successfully',
            'data' => $review
        ]);
    }
}


