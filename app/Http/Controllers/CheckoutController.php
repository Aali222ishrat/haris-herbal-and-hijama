<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Cart;
use App\Models\Category;
use App\Models\WebsiteSetting;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Storage;


class CheckoutController extends Controller
{
    public function index()
    {

        $setting = WebsiteSetting::first();

        $categories = Category::with('subcategories')
                    ->where('status',1)
                    ->get();

        $cartItems = Cart::with('product.images')
            ->where('session_id', session()->getId())
            ->get();

        if($cartItems->count()==0){

            return redirect()
                ->route('cart.index')
                ->with('error','Cart is Empty.');

        }

        return view('checkout',compact(

            'setting',

            'categories',

            'cartItems'

        ));

    }

    public function placeOrder(Request $request)
    
{
   
    $request->validate([

    'customer_name' => 'required|string|max:255',
    'phone'         => 'required|string|max:20',
    'email'         => 'nullable|email',
    'city'          => 'required|string|max:100',
    'address'       => 'required|string',
    'notes'         => 'nullable|string',

    'payment_method' => 'required',

    'account_number' => 'nullable|string|max:100',
    'account_holder' => 'nullable|string|max:100',
    'bank_name'      => 'nullable|string|max:100',
    'transaction_id' => 'nullable|string|max:100',
    'payment_receipt' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',

]);

    $cartItems = Cart::with('product')
            ->where('session_id', session()->getId())
            ->get();

    if($cartItems->count() == 0){

        return back()->with('error','Cart is empty.');

    }

    DB::beginTransaction();

    try{

        $subtotal = 0;

        foreach($cartItems as $item){

            $subtotal += ($item->price * $item->quantity);

        }

        $receipt = null;

if ($request->hasFile('payment_receipt')) {

    $receipt = $request
        ->file('payment_receipt')
        ->store('payment-receipts', 'public');

}
           
       $order = Order::create([
        

    'order_no' => 'HH' . time(),

    'customer_name' => $request->customer_name,
    'phone'         => $request->phone,
    'email'         => $request->email,
    'city'          => $request->city,
    'address'       => $request->address,
    'notes'         => $request->notes,

    // Payment
    'payment_method' => $request->payment_method,
    'account_number' => $request->account_number,
    'account_holder' => $request->account_holder,
    'bank_name'      => $request->bank_name,
    'transaction_id' => $request->transaction_id,

    // Order
    'payment_status' => 'pending',
    'status'         => 'pending',

    // Amount
    'subtotal' => $subtotal,
    'shipping' => 0,
    'total'    => $subtotal,
    'payment_receipt' => $receipt,

]);

        foreach($cartItems as $item){

            OrderItem::create([

                'order_id'      => $order->id,

                'product_id'    => $item->product_id,

                'product_name'  => $item->product->name,

                'product_sku'   => $item->product->sku,

                'product_image' => optional($item->product->images->first())->image,

                'price'         => $item->price,

                'quantity'      => $item->quantity,

                'total'         => $item->price * $item->quantity,

            ]);

            // Reduce Stock

            $product = $item->product;

            $product->stock -= $item->quantity;
            $product->save();

        }
        // ===============================
// Admin Notification
// ===============================



        // Empty Cart


        Cart::where('session_id', session()->getId())->delete();

        DB::commit();
        
        NotificationService::orderPlaced($order);

        return redirect()->route('checkout.success',$order->id);

    }
  // catch (\Throwable $e) {

    //DB::rollBack();

    //return back()->with('error', $e->getMessage());

//}
       catch (\Throwable $e) {

    DB::rollBack();

    dd($e->getMessage(), $e->getFile(), $e->getLine());

}

    

}

public function success(Order $order)
{
    $setting = WebsiteSetting::first();

    $categories = Category::with('subcategories')
                    ->where('status',1)
                    ->get();

    return view('order-success', compact(
        'order',
        'setting',
        'categories'
    ));
}

public function uploadReceipt(Request $request, Order $order)
{
    $request->validate([
        'payment_receipt' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
    ]);

    $receipt = $request
        ->file('payment_receipt')
        ->store('payment-receipts', 'public');

    $order->update([

        'payment_receipt' => $receipt,

        'payment_status' => 'pending',

        'reject_reason' => null,

    ]);

    NotificationService::paymentReceiptUploaded($order);

    return back()->with(
        'success',
        'Receipt uploaded successfully. Please wait for admin verification.'
    );
}

public function trackOrder()
{
    $setting = WebsiteSetting::first();

    $categories = Category::with('subcategories')
                    ->where('status',1)
                    ->get();

    return view('track-order', compact(
        'setting',
        'categories'
    ));
}

public function searchOrder(Request $request)
{
    $request->validate([

        'order_no' => 'required',

        'phone' => 'required',

    ]);

    $setting = WebsiteSetting::first();

    $categories = Category::with('subcategories')
                    ->where('status',1)
                    ->get();

    $order = Order::where('order_no', $request->order_no)
                ->where('phone', $request->phone)
                ->with('items')
                ->first();

    if (!$order) {

        return back()->with(
            'error',
            'Invalid Order Number or Phone Number.'
        );

    }

    return view('track-order', compact(

        'setting',

        'categories',

        'order'

    ));
}

public function reUploadReceipt(Request $request, Order $order)
{
    $request->validate([
        'payment_receipt' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
    ]);

    // Purani receipt delete
    if ($order->payment_receipt && Storage::disk('public')->exists($order->payment_receipt)) {

        Storage::disk('public')->delete($order->payment_receipt);

    }

    // Nayi receipt upload
    $receipt = $request
        ->file('payment_receipt')
        ->store('payment-receipts', 'public');

    // Order update
    $order->update([

        'payment_receipt' => $receipt,

        'payment_status' => 'pending',

        'reject_reason' => null,

    ]);

    // Admin notification
    NotificationService::orderPlaced($order);

    return back()->with(
        'success',
        'Receipt uploaded successfully. Please wait for verification.'
    );
}

}