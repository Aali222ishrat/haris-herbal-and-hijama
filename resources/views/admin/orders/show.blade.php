@extends('admin.layout')

@section('title','Order Details')

@section('content')

<main class="ad-main">

    <div class="ad-content">

        @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

        @endif

        <div class="ad-page-head d-flex justify-content-between align-items-center">

            <div>
                <h2>Order Details</h2>
                <small>Order #{{ $order->order_no }}</small>
            </div>

            <a href="{{ route('admin.orders.index') }}" class="ad-btn ghost">
                <i class="fa-solid fa-arrow-left"></i>
                Back
            </a>

            <a href="{{ route('admin.orders.invoice', $order) }}" class="ad-btn green">

                <i class="fa-solid fa-file-invoice"></i>

                Invoice

            </a>

        </div>



        <div class="row">

            <!-- Customer Details -->

            <div class="col-lg-6 mb-4">

                <div class="card shadow-sm">

                    <div class="card-header">
                        <strong>Customer Information</strong>
                    </div>

                    <div class="card-body">

                        <p><strong>Name:</strong> {{ $order->customer_name }}</p>

                        <p><strong>Phone:</strong> {{ $order->phone }}</p>

                        <p><strong>Email:</strong> {{ $order->email ?? '-' }}</p>

                        <p><strong>City:</strong> {{ $order->city }}</p>

                        <p><strong>Address:</strong> {{ $order->address }}</p>

                        <p><strong>Notes:</strong> {{ $order->notes ?? '-' }}</p>

                    </div>

                </div>

            </div>



            <!-- Order Summary -->

            <div class="col-lg-6 mb-4">

                <div class="card shadow-sm">

                    <div class="card-header">
                        <strong>Order Summary</strong>
                    </div>

                    <div class="card-body">

                        <p><strong>Order No:</strong> {{ $order->order_no }}</p>

                        <p><strong>Payment:</strong> {{ strtoupper($order->payment_method) }}</p>

                        <p>

                            <strong>Payment Status :</strong>

                            @if($order->payment_status == 'paid')

                            <span class="badge bg-success">Paid</span>

                            @else

                            <span class="badge bg-warning text-dark">Pending</span>

                            @endif

                        </p>

                        <hr>



                        <form action="{{ route('admin.orders.updatePaymentStatus', $order) }}" method="POST">

                            @csrf
                            @method('PATCH')

                            <label class="form-label">
                                <strong>Payment Status</strong>
                            </label>

                            <select name="payment_status" class="form-select mb-3">

                                <option value="pending" {{ $order->payment_status == 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>

                                <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>
                                    Paid
                                </option>

                                <option value="rejected" {{ $order->payment_status=='rejected' ? 'selected' : '' }}>
                                    Rejected
                                </option>

                            </select>

                            <div class="mt-3" id="rejectReasonBox">

    <label class="form-label">

        Reject Reason

    </label>

    <textarea
        name="reject_reason"
        class="form-control"
        rows="3">{{ $order->reject_reason }}</textarea>

</div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-credit-card"></i>
                                Update Payment
                            </button>

                        </form>

                        <hr>

                        <p><strong>Subtotal:</strong> Rs. {{ number_format($order->subtotal,2) }}</p>

                        <p><strong>Shipping:</strong> Rs. {{ number_format($order->shipping,2) }}</p>

                        <h5><strong>Total:</strong> Rs. {{ number_format($order->total,2) }}</h5>

                        <hr>

                        <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">

                            @csrf
                            @method('PATCH')

                            <label class="form-label">
                                <strong>Order Status</strong>
                            </label>

                            <select name="status" class="form-select mb-3">

                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>

                                <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>
                                    Confirmed
                                </option>

                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>
                                    Processing
                                </option>

                                <option value="on_the_way" {{ $order->status == 'on_the_way' ? 'selected' : '' }}>
                                    On The Way
                                </option>

                                <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>
                                    Delivered
                                </option>

                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>
                                    Cancelled
                                </option>

                            </select>

                            <button type="submit" class="btn btn-success">

                                <i class="fa-solid fa-truck"></i>

                                Update Order Status

                            </button>

                        </form>

                        <hr>

                        <h5 class="mb-3">
                            <i class="fa-solid fa-credit-card"></i>
                            Payment Information
                        </h5>

                        <p>
                            <strong>Payment Method :</strong>

                            {{ strtoupper($order->payment_method) }}

                        </p>

                        @if($order->payment_method != 'cod')

                        <p>
                            <strong>Account Number :</strong>

                            {{ $order->account_number ?? '-' }}

                        </p>

                        <p>
                            <strong>Account Holder :</strong>

                            {{ $order->account_holder ?? '-' }}

                        </p>

                        @endif

                        @if($order->payment_method == 'bank')

                        <p>

                            <strong>Bank Name :</strong>

                            {{ $order->bank_name ?? '-' }}

                        </p>

                        @endif


                        @if($order->transaction_id)

                        <p>

                            <strong>Transaction ID :</strong>

                            {{ $order->transaction_id }}

                        </p>

                        @endif


                        <hr>

                        <h5 class="mb-3">

                            <i class="fa-solid fa-file-invoice"></i>

                            Payment Receipt

                        </h5>

                        @if($order->payment_receipt)

                        @php

                        $ext = pathinfo($order->payment_receipt, PATHINFO_EXTENSION);

                        @endphp


                        @if(in_array(strtolower($ext),['jpg','jpeg','png','webp']))

                        <img src="{{ asset('storage/'.$order->payment_receipt) }}" class="img-fluid rounded border mb-3"
                            style="max-height:350px;">

                        @else

                        <a href="{{ asset('storage/'.$order->payment_receipt) }}" target="_blank"
                            class="btn btn-danger">

                            <i class="fa-solid fa-file-pdf"></i>

                            View Receipt

                        </a>

                        @endif

                        @else

                        <div class="alert alert-warning">

                            No payment receipt uploaded.

                        </div>

                        @endif



                    </div>

                </div>

            </div>

        </div>

        <!-- Ordered Products -->

        <div class="card shadow-sm">

            <div class="card-header">

                <strong>Ordered Products</strong>

            </div>

            <div class="card-body table-responsive">

                <table class="table table-bordered align-middle">

                    <thead>

                        <tr>

                            <th>Image</th>

                            <th>Product</th>

                            <th>SKU</th>

                            <th>Price</th>

                            <th>Qty</th>

                            <th>Total</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($order->items as $item)

                        <tr>

                            <td width="80">

                                @if($item->product_image)

                                <img src="{{ asset($item->product_image) }}" width="60">

                                @else

                                -

                                @endif

                            </td>

                            <td>{{ $item->product_name }}</td>

                            <td>{{ $item->product_sku }}</td>

                            <td>Rs. {{ number_format($item->price,2) }}</td>

                            <td>{{ $item->quantity }}</td>

                            <td>Rs. {{ number_format($item->total,2) }}</td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</main>

<script>

function toggleRejectBox(){

    let status=document.querySelector('[name=payment_status]').value;

    let box=document.getElementById('rejectReasonBox');

    if(status=="rejected"){

        box.style.display="block";

    }else{

        box.style.display="none";

    }

}

document.querySelector('[name=payment_status]')
.addEventListener('change',toggleRejectBox);

toggleRejectBox();

</script>
@endsection