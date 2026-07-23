@extends('admin.layout')

@section('title','Payment Receipt')

@section('content')

<div class="container">

    <div class="card shadow">

        <div class="card-body">

            <div class="d-flex justify-content-between">

                <div>

                    <h2>Haris Herbal Clinic</h2>

                    <p>Payment Receipt</p>

                </div>

                <div>

                    <button onclick="window.print()"
                            class="btn btn-success">

                        <i class="fa fa-print"></i>

                        Print

                    </button>

                </div>

            </div>

            <hr>

            <table class="table">

                <tr>

                    <th>Invoice</th>

                    <td>{{ $clinicPayment->invoice_no }}</td>

                </tr>

                <tr>

                    <th>Patient</th>

                    <td>{{ $clinicPayment->appointment->patient_name }}</td>

                </tr>

                <tr>

                    <th>Phone</th>

                    <td>{{ $clinicPayment->appointment->phone }}</td>

                </tr>

                <tr>

                    <th>Appointment Date</th>

                    <td>{{ $clinicPayment->appointment->appointment_date }}</td>

                </tr>

                <tr>

                    <th>Amount</th>

                    <td>Rs {{ number_format($clinicPayment->amount,2) }}</td>

                </tr>

                <tr>

                    <th>Payment Method</th>

                    <td>{{ ucfirst($clinicPayment->payment_method) }}</td>

                </tr>

                <tr>

                    <th>Status</th>

                    <td>

                        <span class="badge bg-success">

                            {{ ucfirst($clinicPayment->status) }}

                        </span>

                    </td>

                </tr>

                <tr>

                    <th>Paid On</th>

                    <td>{{ optional($clinicPayment->paid_at)->format('d M Y h:i A') }}</td>

                </tr>

            </table>

        </div>

    </div>

</div>

@endsection