@extends('admin.layout')

@section('title','Add Clinic Payment')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3>Add Clinic Payment</h3>

        <a href="{{ route('admin.clinic-payments.index') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>

    </div>

    <div class="card shadow-sm">

        <div class="card-body">

            <form action="{{ route('admin.clinic-payments.store') }}" method="POST">

                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">Appointment</label>

                        <select name="appointment_id" class="form-select" required>

                            <option value="">Select Appointment</option>

                            @foreach($appointments as $appointment)

                                <option value="{{ $appointment->id }}">

                                    {{ $appointment->patient_name }}
                                    ({{ $appointment->appointment_date }})

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">Amount</label>

                        <input type="number"
                               name="amount"
                               class="form-control"
                               required>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">Payment Method</label>

                        <select name="payment_method" class="form-select">

                            <option value="cash">Cash</option>

                            <option value="jazzcash">JazzCash</option>

                            <option value="easypaisa">EasyPaisa</option>

                            <option value="bank_transfer">Bank Transfer</option>

                        </select>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">Payment Status</label>

                        <select name="payment_status" class="form-select">

                            <option value="paid">Paid</option>

                            <option value="pending">Pending</option>

                        </select>

                    </div>

                    <div class="col-12 mb-3">

                        <label class="form-label">Notes</label>

                        <textarea name="notes"
                                  rows="4"
                                  class="form-control"></textarea>

                    </div>

                </div>

                <button class="btn btn-success">

                    <i class="fa-solid fa-floppy-disk"></i>

                    Save Payment

                </button>

            </form>

        </div>

    </div>

</div>

@endsection