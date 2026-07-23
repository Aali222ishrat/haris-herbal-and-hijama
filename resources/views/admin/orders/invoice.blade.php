<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Invoice {{ $order->order_no }}</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <style>

       

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

@page{
    size:A4;
    margin:5mm;
}

body{

    background:#f3f5f7;
    font-family:Arial,Helvetica,sans-serif;
    color:#222;
    font-size:13px;
    line-height:1.2;

}

.invoice{

    width:100%;
    max-width:820px;
    margin:0 auto;
    background:#fff;
    padding:12px;
    border-radius:8px;
    box-shadow:0 2px 10px rgba(0,0,0,.08);

}

.top-buttons{

    margin-bottom:8px;

}

.brand h2{

    color:#198754;
    font-size:22px;
    font-weight:700;
    margin:0;

}

.brand p{

    margin:0;
    font-size:13px;
    color:#666;
    line-height:1.2;

}

.invoice-title h1{

    color:#198754;
    font-size:28px;
    margin:0;

}

.invoice-title p{

    margin:2px 0;
    font-size:13px;

}

.row{

    margin-bottom:8px !important;

}

.info-box{

    background:#fafafa;
    border:1px solid #e8e8e8;
    border-radius:6px;
    padding:8px;
    min-height:auto;

}

.section-title{

    color:#198754;
    font-size:15px;
    font-weight:700;
    margin-bottom:6px;

}

.info-box p{

    margin-bottom:4px;
    font-size:13px;
    line-height:1.2;

}

hr{

    margin:8px 0;
}

.table{

    margin-bottom:8px;

}

.table thead{

    background:#198754;
    color:#fff;

}

.table th{

    padding:6px;
    font-size:12px;
    font-weight:600;

}

.table td{

    padding:5px;
    font-size:12px;
    vertical-align:middle;

}

.table img{

    width:35px;
    height:35px;
    object-fit:cover;
    border-radius:4px;

}

.summary{

    width:240px;
    margin-left:auto;
    margin-top:5px;

}

.summary td{

    padding:5px;
    font-size:13px;

}

.grand{

    color:#198754;
    font-size:16px;
    font-weight:bold;

}

.badge{

    font-size:11px;
    padding:4px 8px;

}

.text-center{

    margin-top:8px !important;

}

.text-center h5{

    font-size:15px;
    margin-bottom:3px;

}

.text-center p{

    font-size:11px;
    margin-bottom:2px;
    color:#777;

}

small{

    font-size:11px;

}

@media print{

    body{

        background:#fff;
        font-size:11px;

    }

    .top-buttons{

        display:none;

    }

    .invoice{

        max-width:100%;
        margin:0;
        padding:6px;
        border-radius:0;
        box-shadow:none;

    }

    .row{

        margin-bottom:5px !important;

    }

    .info-box{

        padding:6px;

    }

    .table{

        margin-bottom:5px;

    }

    .table th,
    .table td{

        padding:4px;
        font-size:11px;

    }

    hr{

        margin:5px 0;

    }

    .summary{

        width:220px;

    }

    .text-center{

        margin-top:5px !important;

    }

}



    </style>

</head>

<body>

<div class="invoice">

    <div class="top-buttons d-flex justify-content-between">

        <a href="{{ route('admin.orders.show',$order) }}"
           class="btn btn-secondary">

            <i class="fa fa-arrow-left"></i>

            Back

        </a>

        <button onclick="window.print()"
                class="btn btn-success">

            <i class="fa fa-print"></i>

            Print Invoice

        </button>

    </div>

    <div class="row align-items-center mb-1">

        <div class="col-md-6">

            <div class="brand">

               <div class="d-flex align-items-center">

    @if(!empty($setting->logo))

        <img src="{{ asset('uploads/settings/'.$setting->logo) }}"
             alt="Logo"
             style="height:70px; margin-right:15px;">

    @endif

    <div>

        <h2>Haris Herbal</h2>

        <p class="mb-0">

            Clinic & Hijama Center

        </p>

    </div>

</div>

                <p>Pakistan</p>

            </div>

        </div>

        <div class="col-md-6 text-end">

            <div class="invoice-title">

                <h1>INVOICE</h1>

                <p><strong>Invoice #</strong> {{ $order->order_no }}</p>

                <p><strong>Date :</strong> {{ $order->created_at->format('d M Y') }}</p>

            </div>

        </div>

    </div>

    <div class="row mb-1">

        <div class="col-md-6">

            <div class="info-box">

                <div class="section-title">

                    Customer Details

                </div>

                <p><strong>Name:</strong>

                    {{ $order->customer_name }}

                </p>

                <p><strong>Phone:</strong>

                    {{ $order->phone }}

                </p>

                <p><strong>Email:</strong>

                    {{ $order->email ?? '-' }}

                </p>

                <p><strong>City:</strong>

                    {{ $order->city }}

                </p>

                <p><strong>Address:</strong>

                    {{ $order->address }}

                </p>

            </div>

        </div>

        <div class="col-md-6">

            <div class="info-box">

                <div class="section-title">

                    Order Details

                </div>

                <p>

                    <strong>Payment:</strong>

                    {{ strtoupper($order->payment_method) }}

                </p>

                <p>

                    <strong>Payment Status:</strong>

                    {{ ucfirst($order->payment_status) }}

                </p>

                <p>

                    <strong>Order Status:</strong>

                    {{ ucfirst($order->status) }}

                </p>

            </div>

        </div>

    </div>

    <hr class="my-4">

<h4 class="section-title">

    Ordered Products

</h4>

<table class="table table-bordered align-middle">

    <thead>

        <tr>

            <th width="8%">#</th>

            <th width="45%">Product</th>

            <th width="15%">Price</th>

            <th width="12%">Qty</th>

            <th width="20%">Total</th>

        </tr>

    </thead>

    <tbody>

        @foreach($order->items as $item)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>

                    <strong>{{ $item->product_name }}</strong>

                    <br>

                    <small class="text-muted">

                        SKU : {{ $item->product_sku }}

                    </small>

                </td>

                <td>

                    Rs. {{ number_format($item->price,2) }}

                </td>

                <td>

                    {{ $item->quantity }}

                </td>

                <td>

                    Rs. {{ number_format($item->total,2) }}

                </td>

            </tr>

        @endforeach

    </tbody>

</table>

<div class="summary">

    <table class="table">

        <tr>

            <td>

                <strong>Subtotal</strong>

            </td>

            <td class="text-end">

                Rs. {{ number_format($order->subtotal,2) }}

            </td>

        </tr>

        <tr>

            <td>

                <strong>Shipping</strong>

            </td>

            <td class="text-end">

                Rs. {{ number_format($order->shipping,2) }}

            </td>

        </tr>

        <tr>

            <td class="grand">

                Grand Total

            </td>

            <td class="grand text-end">

                Rs. {{ number_format($order->total,2) }}

            </td>

        </tr>

    </table>

</div>

<hr class="mt-1">

<div class="text-center">

    <h5 class="text-success">

        Thank You for Shopping with Haris Herbal 🌿

    </h5>

    <hr>

<div class="text-center text-muted">

    <small>

        © {{ date('Y') }}

        Haris Herbal Clinic & Hijama Center

        <br>

        This is a computer-generated invoice.

    </small>

</div>

</body>

</html>

    <p class="text-muted">

        We appreciate your trust in our herbal products and services.

    </p>

</div>