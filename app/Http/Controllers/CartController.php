<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Category;
use App\Models\WebsiteSetting;


class CartController extends Controller
{
    // ===========================
    // CART PAGE
    // ===========================

   public function index()
{
    $setting = WebsiteSetting::first();

    $categories = Category::with('subcategories')
                    ->where('status',1)
                    ->orderBy('id')
                    ->get();

    $cartItems = Cart::with('product.images')
                ->where('session_id', session()->getId())
                ->get();

    return view('cart', compact(
        'setting',
        'categories',
        'cartItems'
    ));
}

    // ===========================
    // ADD TO CART
    // ===========================

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);

        if($product->stock < $request->quantity){

            return response()->json([
                'status' => false,
                'message' => 'Not enough stock available.'
            ]);
        }

        $cart = Cart::where('session_id', session()->getId())
            ->where('product_id', $product->id)
            ->first();

        if($cart){

            $cart->quantity += $request->quantity;
            $cart->save();

        }else{

            Cart::create([

                'session_id' => session()->getId(),

                'product_id' => $product->id,

                'quantity'   => $request->quantity,

                'price'      => $product->sale_price
                                ? $product->sale_price
                                : $product->regular_price

            ]);

        }

        return response()->json([

    'status' => true,

    'message' => 'Product added to cart successfully.',

    'cartCount' => Cart::where('session_id', session()->getId())
                    ->sum('quantity')

]);
    }

    // ==============================
// UPDATE QUANTITY
// ==============================

public function update(Request $request, Cart $cart)
{
   if ($cart->session_id != session()->getId()) {
    abort(403);
}

    $request->validate([

        'quantity'=>'required|integer|min:1'

    ]);

    if($request->quantity > $cart->product->stock){

        return response()->json([

            'status'=>false,

            'message'=>'Stock not available.'

        ]);

    }

    $cart->quantity = $request->quantity;

    $cart->save();

    return response()->json([

        'status'=>true

    ]);
}


// ==============================
// REMOVE PRODUCT
// ==============================

public function destroy(Cart $cart)
{
    if ($cart->session_id != session()->getId()) {
    abort(403);
}

    $cart->delete();

    return response()->json([

        'status'=>true

    ]);
}
}