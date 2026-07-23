<style>
    /*========================================
ORDER SUCCESS
========================================*/

.success-card{

    background:#fff;

    border-radius:20px;

    padding:50px;

    box-shadow:0 15px 40px rgba(0,0,0,.08);

    text-align:center;

}

.success-icon{

    width:110px;

    height:110px;

    margin:auto;

    border-radius:50%;

    background:#eaf8ef;

    display:flex;

    align-items:center;

    justify-content:center;

}

.success-icon i{

    font-size:55px;

    color:#198754;

}

.order-info{

    margin-top:35px;

    text-align:left;

}

.info-row{

    display:flex;

    justify-content:space-between;

    padding:14px 0;

    border-bottom:1px solid #eee;

}

.info-row:last-child{

    border:none;

}

.info-row span{

    color:#666;

}

.success-card .btn{

    padding:14px 35px;

    border-radius:12px;

    font-weight:600;

}
    </style>
@extends('layouts.app')

@section('title','Order Success')

@section('content')

<section class="order-success py-5">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-7">

                <div class="success-card">

                    <div class="success-icon">

                        <i class="fas fa-check-circle"></i>

                    </div>

                    <h2 class="mt-4">

                        Thank You!

                    </h2>

                    <h4 class="text-success mb-3">

                        Your Order Has Been Placed Successfully

                    </h4>

                    <p class="text-muted">

                        We have received your order successfully.

                        Our team will contact you soon.

                    </p>

                    <hr>

                    <div class="order-info">

                        <div class="info-row">

                            <span>Order Number</span>

                            <strong>

                                {{ $order->order_no }}

                            </strong>

                        </div>

                        <div class="info-row">

                            <span>Customer</span>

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

                            <span>Payment Method</span>

                            <strong>

                                {{ ucfirst($order->payment_method) }}

                            </strong>

                        </div>

                        <div class="info-row">

                            <span>Order Status</span>

                            <span class="badge bg-warning">

                                Pending

                            </span>

                        </div>

                        <div class="info-row">

                            <span>Total Amount</span>

                            <strong class="text-success">

                                PKR {{ number_format($order->total) }}

                            </strong>

                        </div>

                    </div>

                    <div class="mt-5 text-center">

                        <a href="{{ route('products') }}"
                           class="btn btn-success px-5">

                            Continue Shopping

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection