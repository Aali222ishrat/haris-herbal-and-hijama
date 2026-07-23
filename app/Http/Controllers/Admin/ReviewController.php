<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with('product')
            ->latest()
            ->paginate(15);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function approve(Review $review)
    {
        $review->update([
            'approved' => true
        ]);

        $this->updateProductRating($review->product_id);

        return back()->with('success', 'Review approved successfully.');
    }

    public function reject(Review $review)
    {
        $review->update([
            'approved' => false
        ]);

        $this->updateProductRating($review->product_id);

        return back()->with('success', 'Review rejected successfully.');
    }

    public function destroy(Review $review)
    {
        $productId = $review->product_id;

        $review->delete();

        $this->updateProductRating($productId);

        return back()->with('success', 'Review deleted successfully.');
    }

    private function updateProductRating($productId)
    {
        $product = Product::find($productId);

        if (!$product) {
            return;
        }

        $approvedReviews = Review::where('product_id', $productId)
            ->where('approved', 1);

        $product->update([
    'reviews' => $approvedReviews->count(),

    'rating' => round(
        $approvedReviews->avg('rating') ?? 5,
        1
    ),
]);
    }
}