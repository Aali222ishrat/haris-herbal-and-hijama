<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>{{ $title }}</title>

</head>

<body style="margin:0;padding:30px;background:#f4f6f9;">

    <table width="100%" cellpadding="0" cellspacing="0">

        <tr>

            <td align="center">

                <table width="650" cellpadding="0" cellspacing="0"
                    style="background:#fff;border-radius:12px;overflow:hidden;">

                    <tr>

                        <td style="background:#0b7a4b;color:#fff;padding:25px;text-align:center;">

                            <h1 style="margin:0">

                                Haris Herbal Clinic

                            </h1>

                            <p style="margin-top:8px">

                                Herbal Store & Hijama Center

                            </p>

                        </td>

                    </tr>

                    <tr>

                        <td style="padding:35px">

                            <h2>

                                Hello {{ $order->customer_name }}

                            </h2>

                            <p>

                                {{ $messageText }}

                            </p>

                            <hr>

                            <table width="100%">

                                <tr>

                                    <td>

                                        <b>Order Number</b>

                                    </td>

                                    <td>

                                        {{ $order->order_no }}

                                    </td>

                                </tr>

                                <tr>

                                    <td>

                                        <b>Payment Method</b>

                                    </td>

                                    <td>

                                        {{ strtoupper($order->payment_method) }}

                                    </td>

                                </tr>

                                <tr>

                                    <td>

                                        <b>Status</b>

                                    </td>

                                    <td>

                                        {{ strtoupper($order->status) }}

                                    </td>

                                </tr>

                                <tr>

                                    <td>

                                        <b>Total</b>

                                    </td>

                                    <td>

                                        Rs {{ number_format($order->total,2) }}

                                    </td>

                                </tr>

                            </table>

                            <hr>

                            <h3>

                                Ordered Products

                            </h3>

                            <table width="100%" border="1" cellpadding="10" style="border-collapse:collapse">

                                <tr>

                                    <th>Product</th>

                                    <th>Qty</th>

                                    <th>Price</th>

                                    <th>Total</th>

                                </tr>

                                @foreach($order->items as $item)

                                <tr>

                                    <td>{{ $item->product_name }}</td>

                                    <td>{{ $item->quantity }}</td>

                                    <td>Rs {{ number_format($item->price,2) }}</td>

                                    <td>Rs {{ number_format($item->total,2) }}</td>

                                </tr>

                                @endforeach

                            </table>

                            <br>

                            <p>

                                Thank you for choosing

                                <strong>

                                    Haris Herbal Clinic

                                </strong>

                            </p>

                        </td>

                    </tr>

                    <tr>

                        <td style="background:#0b7a4b;color:#fff;padding:15px;text-align:center">

                            © {{ date('Y') }}

                            Haris Herbal Clinic

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

    </table>

</body>

</html>