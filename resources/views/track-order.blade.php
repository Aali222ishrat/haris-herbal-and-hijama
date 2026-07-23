@extends('layouts.app')

@section('title','Track Order')

@section('content')

<style>

.track-section{

    padding:80px 0;

    background:#f8f9fa;

}

.track-card{

    background:#fff;

    border-radius:18px;

    padding:35px;

    box-shadow:0 10px 30px rgba(0,0,0,.08);

}

.track-title{

    font-size:30px;

    font-weight:700;

    margin-bottom:10px;

}

.track-subtitle{

    color:#777;

    margin-bottom:35px;

}

.info-box{

    background:#fff;

    border-radius:15px;

    border:1px solid #eee;

    padding:20px;

    height:100%;

}

.info-box h6{

    font-weight:700;

    margin-bottom:15px;

}

.info-row{

    display:flex;

    justify-content:space-between;

    border-bottom:1px solid #eee;

    padding:12px 0;

}

.info-row:last-child{

    border:none;

}

.status-card{

    border-radius:15px;

    padding:20px;

    color:#fff;

    text-align:center;

    margin-bottom:20px;

}

.status-card h4{

    margin:0;

    font-size:18px;

}

.status-card p{

    margin:8px 0 0;

    font-size:26px;

    font-weight:bold;

}

.payment{

    background:#198754;

}

.order{

    background:#0d6efd;

}

</style>

<section class="track-section">

<div class="container">

<div class="row justify-content-center">

<div class="col-lg-10">

<div class="track-card">

<h2 class="track-title">

<i class="fa-solid fa-magnifying-glass"></i>

Track Your Order

</h2>

<p class="track-subtitle">

Enter your Order Number and Phone Number.

</p>

@if(session('error'))

<div class="alert alert-danger">

{{ session('error') }}

</div>

@endif

<form method="POST"

action="{{ route('track.order.search') }}">

@csrf

<div class="row">

<div class="col-md-5 mb-3">

<label class="form-label">

Order Number

</label>

<input

type="text"

name="order_no"

class="form-control"

placeholder="HH123456"

required>

</div>

<div class="col-md-5 mb-3">

<label class="form-label">

Phone Number

</label>

<input

type="text"

name="phone"

class="form-control"

placeholder="03XXXXXXXXX"

required>

</div>

<div class="col-md-2 d-grid">

<label class="form-label">&nbsp;</label>

<button class="btn btn-success">

Search

</button>

</div>

</div>

</form>
@if(isset($order))

<hr class="my-5">

<div class="row">

<div class="col-md-6">

<div class="status-card payment">

<h4>

Payment Status

</h4>

<p>

{{ strtoupper($order->payment_status) }}

</p>

</div>

</div>

<div class="col-md-6">

<div class="status-card order">

<h4>

Order Status

</h4>

<p>

{{ strtoupper($order->status) }}

</p>

</div>

</div>

</div>

<div class="row">

<div class="col-lg-6 mb-4">

<div class="info-box">

<h6>

Customer Information

</h6>

<div class="info-row">

<span>Name</span>

<strong>

{{ $order->customer_name }}

</strong>

</div>

<div class="info-row">

<span>Phone</span>

<strong>

{{ $order->phone }}

</strong>

</div>

<div class="info-row">

<span>Order No</span>

<strong>

{{ $order->order_no }}

</strong>

</div>

<div class="info-row">

<span>Payment</span>

<strong>

{{ strtoupper($order->payment_method) }}

</strong>

</div>

</div>

</div>

<div class="col-lg-6 mb-4">

<div class="info-box">

<h6>

Order Summary

</h6>

<div class="info-row">

<span>Subtotal</span>

<strong>

Rs {{ number_format($order->subtotal) }}

</strong>

</div>

<div class="info-row">

<span>Shipping</span>

<strong>

Rs {{ number_format($order->shipping) }}

</strong>

</div>

<div class="info-row">

<span>Total</span>

<strong class="text-success">

Rs {{ number_format($order->total) }}

</strong>

</div>

</div>

</div>

</div>

<div class="row">

    <div class="col-lg-6 mb-4">

        <div class="info-box">

            <h6>
                Payment Information
            </h6>

            <div class="info-row">
                <span>Payment Method</span>
                <strong>{{ strtoupper($order->payment_method) }}</strong>
            </div>

            @if($order->payment_method != 'cod')

                <div class="info-row">
                    <span>Account Number</span>
                    <strong>{{ $order->account_number ?? '-' }}</strong>
                </div>

                <div class="info-row">
                    <span>Account Holder</span>
                    <strong>{{ $order->account_holder ?? '-' }}</strong>
                </div>

            @endif

            @if($order->payment_method == 'bank')

                <div class="info-row">
                    <span>Bank Name</span>
                    <strong>{{ $order->bank_name ?? '-' }}</strong>
                </div>

            @endif

        </div>

    </div>

    <div class="col-lg-6 mb-4">

        <div class="info-box">

            <h6>
                Payment Receipt
            </h6>

            @if($order->payment_receipt)

                @php
                    $extension = strtolower(pathinfo($order->payment_receipt, PATHINFO_EXTENSION));
                @endphp

                @if(in_array($extension,['jpg','jpeg','png','webp']))

                    <img
                        src="{{ asset('storage/'.$order->payment_receipt) }}"
                        class="img-fluid rounded border mb-3">

                @else

                    <a href="{{ asset('storage/'.$order->payment_receipt) }}"
                       target="_blank"
                       class="btn btn-primary">

                        <i class="fa-solid fa-file-pdf"></i>

                        View Receipt

                    </a>

                @endif

            @else

                <div class="alert alert-warning mb-0">

                    No receipt uploaded.

                </div>

            @endif

        </div>

    </div>

</div>
@if($order->payment_status == 'rejected')

<div class="alert alert-danger">

    <h5>

        <i class="fa-solid fa-circle-xmark"></i>

        Payment Rejected

    </h5>

    <hr>

    <strong>Reason:</strong>

    {{ $order->reject_reason }}

</div>

@endif

@if($order->payment_status == 'rejected')

<div class="card shadow-sm mt-4">

    <div class="card-header">

        <strong>

            Upload New Receipt

        </strong>

    </div>

    <div class="card-body">

        <form method="POST"

              action="{{ route('track.order.receipt',$order) }}"

              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">

                <label>

                    Select New Receipt

                </label>

                <input
                    type="file"
                    name="payment_receipt"
                    class="form-control"
                    required>

            </div>

            <button class="btn btn-success">

                Upload Again

            </button>

        </form>

    </div>

</div>

@endif
<div class="card shadow-sm mt-4">

    <div class="card-header">

        <strong>
            Ordered Products
        </strong>

    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered align-middle">

            <thead>

                <tr>

                    <th>Image</th>

                    <th>Product</th>

                    <th>Price</th>

                    <th>Qty</th>

                    <th>Total</th>

                </tr>

            </thead>

            <tbody>

                @foreach($order->items as $item)

                <tr>

                    <td width="90">

                        @if($item->product_image)

                            <img src="{{ asset($item->product_image) }}"
                                 width="70"
                                 class="rounded">

                        @else

                            -

                        @endif

                    </td>

                    <td>

                        {{ $item->product_name }}

                    </td>

                    <td>

                        Rs {{ number_format($item->price,2) }}

                    </td>

                    <td>

                        {{ $item->quantity }}

                    </td>

                    <td>

                        <strong>

                            Rs {{ number_format($item->total,2) }}

                        </strong>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

<div class="card shadow-sm mt-4">

    <div class="card-header">

        <strong>

            Order Timeline

        </strong>

    </div>

    <div class="card-body">

        <ul class="list-group">

            <li class="list-group-item d-flex justify-content-between">

                <span>

                    Order Placed

                </span>

                <span class="badge bg-success">

                    Completed

                </span>

            </li>

            <li class="list-group-item d-flex justify-content-between">

                <span>

                    Payment Status

                </span>

                @if($order->payment_status=='paid')

                    <span class="badge bg-success">

                        Paid

                    </span>

                @elseif($order->payment_status=='rejected')

                    <span class="badge bg-danger">

                        Rejected

                    </span>

                @else

                    <span class="badge bg-warning text-dark">

                        Pending

                    </span>

                @endif

            </li>

            <li class="list-group-item d-flex justify-content-between">

                <span>

                    Order Status

                </span>

                <span class="badge bg-primary">

                    {{ ucfirst(str_replace('_',' ',$order->status)) }}

                </span>

            </li>

            <li class="list-group-item d-flex justify-content-between">

                <span>

                    Order Date

                </span>

                <strong>

                    {{ $order->created_at->format('d M Y h:i A') }}

                </strong>

            </li>

        </ul>

    </div>

</div>

<div class="text-center mt-4">

    <a href="{{ route('products') }}"
       class="btn btn-success px-5">

        Continue Shopping

    </a>

</div>

@endif

</div>

</div>

</div>

</div>

</section>

@endsection