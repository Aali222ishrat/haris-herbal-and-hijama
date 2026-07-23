@extends('admin.layout')

@section('title','Orders')

@section('content')

<main class="ad-main">

    <div class="ad-content">

        <div class="ad-page-head">

            <div>
                <h2>Orders</h2>
                <small>Manage all customer orders.</small>
            </div>

            <div>
                <button class="ad-btn gold">
                    <i class="fa-solid fa-cart-shopping"></i>
                    Total Orders : {{ $totalOrders }}
                </button>
            </div>

        </div>

        <div class="row g-3 mb-4">

            <div class="col-md-6 col-xl-3">

                <div class="ad-stat">

                    <div class="icon green">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </div>

                    <div class="label">Total Orders</div>

                    <div class="value">{{ $totalOrders }}</div>

                </div>

            </div>

            <div class="col-md-6 col-xl-3">

                <div class="ad-stat">

                    <div class="icon orange">
                        <i class="fa-solid fa-clock"></i>
                    </div>

                    <div class="label">Pending</div>

                    <div class="value">{{ $pendingOrders }}</div>

                </div>

            </div>

            <div class="col-md-6 col-xl-3">

                <div class="ad-stat">

                    <div class="icon blue">
                        <i class="fa-solid fa-box"></i>
                    </div>

                    <div class="label">Processing</div>

                    <div class="value">{{ $processingOrders }}</div>

                </div>

            </div>

            <div class="col-md-6 col-xl-3">

                <div class="ad-stat">

                    <div class="icon red">
                        <i class="fa-solid fa-ban"></i>
                    </div>

                    <div class="label">Cancelled</div>

                    <div class="value">{{ $cancelledOrders }}</div>

                </div>

            </div>

        </div>

        <div class="card shadow-sm mb-4">

            <div class="card-body">

                <form method="GET" action="{{ route('admin.orders.index') }}">

                    <div class="row align-items-end">

                        <!-- Search -->
                        <div class="col-md-3">
                            <label class="form-label">Search</label>

                            <input type="text" name="search" class="form-control"
                                placeholder="Order No / Customer / Phone" value="{{ request('search') }}">
                        </div>

                        <!-- Date -->
                        <div class="col-md-2">
                            <label class="form-label">Date</label>

                            <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                        </div>

                        <!-- Order Status -->
                        <div class="col-md-2">
                            <label class="form-label">Status</label>

                            <select name="status" class="form-select">

                                <option value="">All</option>

                                <option value="pending" {{ request('status')=='pending' ? 'selected' : '' }}>Pending
                                </option>

                                <option value="confirmed" {{ request('status')=='confirmed' ? 'selected' : '' }}>
                                    Confirmed</option>

                                <option value="processing" {{ request('status')=='processing' ? 'selected' : '' }}>
                                    Processing</option>

                                <option value="on_the_way" {{ request('status')=='on_the_way' ? 'selected' : '' }}>On
                                    The Way</option>

                                <option value="delivered" {{ request('status')=='delivered' ? 'selected' : '' }}>
                                    Delivered</option>

                                <option value="cancelled" {{ request('status')=='cancelled' ? 'selected' : '' }}>
                                    Cancelled</option>

                            </select>
                        </div>

                        <!-- Payment Status -->
                        <div class="col-md-2">

                            <label class="form-label">Payment</label>

                            <select name="payment_status" class="form-select">

                                <option value="">All</option>

                                <option value="pending" {{ request('payment_status')=='pending' ? 'selected' : '' }}>
                                    Pending</option>

                                <option value="paid" {{ request('payment_status')=='paid' ? 'selected' : '' }}>Paid
                                </option>

                                <option value="rejected" {{ request('payment_status')=='rejected' ? 'selected' : '' }}>
                                    Rejected</option>

                            </select>

                        </div>

                        <!-- Payment Method -->
                        <div class="col-md-2">

                            <label class="form-label">Method</label>

                            <select name="payment_method" class="form-select">

                                <option value="">All</option>

                                <option value="cod" {{ request('payment_method')=='cod' ? 'selected' : '' }}>COD
                                </option>

                                <option value="jazzcash" {{ request('payment_method')=='jazzcash' ? 'selected' : '' }}>
                                    JazzCash</option>

                                <option value="easypaisa"
                                    {{ request('payment_method')=='easypaisa' ? 'selected' : '' }}>EasyPaisa</option>

                                <option value="bank" {{ request('payment_method')=='bank' ? 'selected' : '' }}>Bank
                                </option>

                            </select>

                        </div>

                        <!-- Buttons -->
                        <div class="col-md-1 d-grid">

                            <button type="submit" class="btn btn-success mb-2">

                                <i class="fa-solid fa-filter"></i>

                            </button>

                            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">

                                <i class="fa-solid fa-rotate-left"></i>

                            </a>

                        </div>

                    </div>

                </form>

            </div>

        </div>

        <div class="card shadow-sm">

            <div class="card-body table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>

                            <th>#</th>

                            <th>Order No</th>

                            <th>Customer</th>

                            <th>Phone</th>

                            <th>Total</th>

                            <th>Status</th>

                            <th>Payment</th>

                            <th>Receipt</th>

                            <th>Date</th>

                            <th>Action</th>

                        </tr>
                    </thead>

                    <tbody>

                        @forelse($orders as $order)

                        <tr>


                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $order->order_no }}</td>

                            <td>{{ $order->customer_name }}</td>

                            <td>{{ $order->phone }}</td>

                            <td>Rs. {{ number_format($order->total,2) }}</td>

                            <td>

                                @switch($order->status)

                                @case('pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                                @break

                                @case('confirmed')
                                <span class="badge bg-info">Confirmed</span>
                                @break

                                @case('processing')
                                <span class="badge bg-primary">Processing</span>
                                @break

                                @case('on_the_way')
                                <span class="badge bg-secondary">On The Way</span>
                                @break

                                @case('delivered')
                                <span class="badge bg-success">Delivered</span>
                                @break

                                @case('cancelled')
                                <span class="badge bg-danger">Cancelled</span>
                                @break

                                @default
                                <span class="badge bg-dark">{{ ucfirst($order->status) }}</span>

                                @endswitch

                            </td>

                            <td>

                                <div class="mb-2">

                                    @switch($order->payment_method)

                                    @case('cod')
                                    <span class="badge bg-dark">COD</span>
                                    @break

                                    @case('jazzcash')
                                    <span class="badge bg-warning text-dark">JazzCash</span>
                                    @break

                                    @case('easypaisa')
                                    <span class="badge bg-success">EasyPaisa</span>
                                    @break

                                    @case('bank')
                                    <span class="badge bg-primary">Bank Transfer</span>
                                    @break

                                    @endswitch

                                </div>

                                @if($order->payment_status == 'paid')

                                <span class="badge bg-success">
                                    Paid
                                </span>

                                @else

                                <span class="badge bg-warning text-dark">
                                    Pending
                                </span>

                                @endif

                            </td>

                            {{-- Receipt --}}
                            <td>

                                @if($order->payment_receipt)

                                <a href="{{ asset('storage/'.$order->payment_receipt) }}" target="_blank"
                                    class="btn btn-sm btn-primary">

                                    <i class="fa-solid fa-eye"></i> View

                                </a>

                                @else

                                <span class="badge bg-secondary">

                                    No Receipt

                                </span>

                                @endif

                            </td>

                            {{-- Date --}}
                            <td>

                                {{ $order->created_at->format('d M Y') }}

                            </td>

                            {{-- Action --}}
                            <td>

                                <a href="{{ route('admin.orders.show',$order) }}" class="btn btn-sm btn-success">

                                    <i class="fa-solid fa-eye"></i>

                                    View

                                </a>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="10" class="text-center">

                                No Orders Found

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

                <div class="mt-3">

                    {{ $orders->links() }}

                </div>

            </div>

        </div>

    </div>

</main>

@endsection