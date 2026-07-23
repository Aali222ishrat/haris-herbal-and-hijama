<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\WebsiteSetting;
use App\Models\AdminNotification;
use App\Services\NotificationService;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
 public function index(Request $request)
{
    $query = Order::query();

    // Search
    if ($request->filled('search')) {

        $search = $request->search;

        $query->where(function ($q) use ($search) {

            $q->where('order_no', 'like', "%{$search}%")
              ->orWhere('customer_name', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%");

        });
    }

    // Date Filter
    if ($request->filled('date')) {

        $query->whereDate('created_at', $request->date);

    }

    // Order Status Filter
    if ($request->filled('status')) {

        $query->where('status', $request->status);

    }

    // Payment Status Filter
    if ($request->filled('payment_status')) {

        $query->where('payment_status', $request->payment_status);

    }

    // Payment Method Filter
    if ($request->filled('payment_method')) {

        $query->where('payment_method', $request->payment_method);

    }

    $orders = $query->latest()->paginate(10)->withQueryString();

    $totalOrders      = Order::count();
    $pendingOrders    = Order::where('status','pending')->count();
    $processingOrders = Order::where('status','processing')->count();
    $deliveredOrders  = Order::where('status','delivered')->count();
    $cancelledOrders  = Order::where('status','cancelled')->count();

    return view('admin.orders.index', compact(
        'orders',
        'totalOrders',
        'pendingOrders',
        'processingOrders',
        'deliveredOrders',
        'cancelledOrders'
    ));
}
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
         $order->load('items');

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

 public function updateStatus(Request $request, Order $order)
{
    $request->validate([
        'status' => 'required|in:pending,confirmed,processing,on_the_way,delivered,cancelled',
    ]);

    $order->update([
        'status' => $request->status,
    ]);

    // Order Confirm Notification
    if ($request->status == 'confirmed') {

        NotificationService::orderConfirmed($order);

    }

    return back()->with(
        'success',
        'Order status updated successfully.'
    );
}

public function updatePaymentStatus(Request $request, Order $order)
{
    $request->validate([
    'payment_status' => 'required|in:pending,paid,rejected',
    'reject_reason'  => 'nullable|string|max:1000',
]);

    $order->payment_status = $request->payment_status;

if ($request->payment_status == 'paid') {

    $order->status = 'confirmed';
    $order->reject_reason = null;

    NotificationService::paymentReceived($order);
    NotificationService::orderConfirmed($order);

}

elseif ($request->payment_status == 'rejected') {

    $order->reject_reason = $request->reject_reason;
    $order->status = 'pending';

}

$order->save();

return back()->with('success','Payment status updated successfully.');
}



public function invoice(Order $order)
{
    $order->load('items');

    $setting = WebsiteSetting::first();

    return view('admin.orders.invoice', compact(
        'order',
        'setting'
    ));
}
}
