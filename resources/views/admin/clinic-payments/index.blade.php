@extends('admin.layout')

@section('title','Clinic Payments')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h3>Clinic Payments</h3>

    @if(session('success'))

<div class="alert alert-success">
    {{ session('success') }}
</div>

@endif

@if(session('error'))

<div class="alert alert-danger">
    {{ session('error') }}
</div>

@endif

    
       <a href="{{ route('admin.clinic-payments.create') }}" class="btn btn-success">
    <i class="fa-solid fa-plus"></i>
    Add Payment
</a>
    

</div>

<div class="card shadow-sm">

    <div class="card-body table-responsive">

        <table class="table table-bordered align-middle">

            <thead>

                <tr>

                    <th>#</th>

                    <th>Invoice</th>

                    <th>Patient</th>

                    <th>Amount</th>

                    <th>Method</th>

                    <th>Status</th>

                    <th>Date</th>

                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($payments as $payment)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $payment->invoice_no }}</td>

                    <td>{{ $payment->appointment->patient_name }}</td>

                    <td>Rs {{ number_format($payment->amount,2) }}</td>

                    <td>{{ ucfirst($payment->payment_method) }}</td>

                    <td>

                        @if($payment->status=='paid')

                            <span class="badge bg-success">Paid</span>

                        @else

                            <span class="badge bg-warning">Pending</span>

                        @endif

                    </td>

                    <td>

                        {{ optional($payment->paid_at)->format('d M Y') }}

                    </td>

                    <td>

                        <button class="btn btn-sm btn-primary">

                            <i class="fa fa-edit"></i>

                        </button>

                        <button class="btn btn-sm btn-danger">

                            <i class="fa fa-trash"></i>

                        </button>

                        <a href="{{ route('admin.clinic-payments.receipt',$payment) }}"
   class="btn btn-sm btn-dark"
   title="Receipt">

    <i class="fa-solid fa-receipt"></i>

</a>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="8" class="text-center">

                        No Clinic Payments Found

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection