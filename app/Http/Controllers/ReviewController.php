<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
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

        Review::create($validated);

        return redirect()->route('product.detail', $validated['product_id'])
            ->with('success', 'Review submitted successfully!' . (Auth::check() ? '' : ' It will be visible after admin approval.'));
    }

    public function approve(Review $review)
    {
        $review->update(['is_approved' => true]);

        return redirect()->route('admin.reviews')->with('success', 'Review approved successfully.');
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return redirect()->route('admin.reviews')->with('success', 'Review deleted successfully.');
    }
}





