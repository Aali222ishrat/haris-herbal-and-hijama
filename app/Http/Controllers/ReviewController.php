<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'name'   => 'required|string|max:100',
            'email'  => 'nullable|email|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|min:10|max:1000',
        ]);

        Review::create([
            'product_id' => $product->id,
            'user_id'    => auth()->id(),
            'name'       => $request->name,
            'email'      => $request->email,
            'rating'     => $request->rating,
            'review'     => $request->review,
            'approved'   => false,
        ]);

        // Update review count
        $product->update([
            'reviews_count' => Review::where('product_id', $product->id)
                                     ->where('approved', 1)
                                     ->count(),

            'rating' => round(
                Review::where('product_id', $product->id)
                    ->where('approved', 1)
                    ->avg('rating') ?? 5,
                1
            ),
        ]);

        return back()->with(
            'success',
            'Thank you! Your review has been submitted and is waiting for admin approval.'
        );
    }
}