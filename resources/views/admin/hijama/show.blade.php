@extends('admin.layout')

@section('content')

<div class="container-fluid">

    <div class="card shadow border-0">

        <div class="card-header bg-success text-white">

            <h4 class="mb-0">
                Hijama Booking Details
            </h4>

        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <strong>Patient Name</strong>
                    <br>
                    {{ $booking->patient_name }}
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Phone</strong>
                    <br>
                    {{ $booking->phone }}
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Email</strong>
                    <br>
                    {{ $booking->email }}
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Age</strong>
                    <br>
                    {{ $booking->age }}
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Gender</strong>
                    <br>
                    {{ $booking->gender }}
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Date</strong>
                    <br>
                    {{ $booking->appointment_date }}
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Time</strong>
                    <br>
                    {{ $booking->appointment_time }}
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Treatment</strong>
                    <br>
                    {{ $booking->hijama_treatment }}
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Body Area</strong>
                    <br>
                    {{ $booking->body_area }}
                </div>

                <div class="col-md-12 mb-3">
                    <strong>Problem</strong>

                    <div class="border rounded p-3 mt-2">

                        {{ $booking->problem }}

                    </div>

                </div>

                <div class="col-md-12">

                    <a href="{{ route('admin.hijama.index') }}" class="btn btn-secondary">

                        Back

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection