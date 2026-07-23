@extends('admin.layout')

@section('title','Appointment Details')

@section('content')

<main class="ad-main">

    <div class="ad-content">

        <div class="ad-page-head mb-4">

            <h2>Appointment Details</h2>

            <small>View patient appointment information.</small>

        </div>

        <div class="card shadow-sm">

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="fw-bold">Patient Name</label>

                        <p>{{ $appointment->patient_name }}</p>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="fw-bold">Phone</label>

                        <p>{{ $appointment->phone }}</p>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="fw-bold">Email</label>

                        <p>{{ $appointment->email ?? '-' }}</p>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="fw-bold">Age</label>

                        <p>{{ $appointment->age }}</p>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="fw-bold">Gender</label>

                        <p>{{ $appointment->gender }}</p>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="fw-bold">Department</label>

                        <p>{{ $appointment->department }}</p>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="fw-bold">Appointment Type</label>

                        <p>{{ $appointment->appointment_type }}</p>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="fw-bold">Date</label>

                        <p>{{ date('d M Y', strtotime($appointment->appointment_date)) }}</p>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="fw-bold">Time</label>

                        <p>{{ $appointment->appointment_time }}</p>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="fw-bold">Status</label>

                        <p>

                            @if($appointment->status=='pending')

                            <span class="badge bg-warning text-dark">

                                Pending

                            </span>

                            @elseif($appointment->status=='approved')

                            <span class="badge bg-primary">

                                Approved

                            </span>

                            @elseif($appointment->status=='completed')

                            <span class="badge bg-success">

                                Completed

                            </span>

                            @else

                            <span class="badge bg-danger">

                                Cancelled

                            </span>

                            @endif

                        </p>

                    </div>

                    <div class="col-12 mb-3">

                        <label class="fw-bold">

                            Health Concern

                        </label>

                        <div class="border rounded p-3 bg-light">

                            {{ $appointment->problem }}

                        </div>

                    </div>

                    <div class="col-12">

                        <a href="{{ route('admin.appointments.index') }}" class="btn btn-secondary">

                            <i class="fa-solid fa-arrow-left"></i>

                            Back

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="card mt-4">
    <div class="card-header">
        <h5>Appointment Status</h5>
    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <h5 class="mb-4">

            @if($appointment->status == 'pending')
                <span class="badge bg-warning">Pending</span>

            @elseif($appointment->status == 'approved')
                <span class="badge bg-success">approved</span>

            @elseif($appointment->status == 'completed')
                <span class="badge bg-primary">Completed</span>

            @else
                <span class="badge bg-danger">Cancelled</span>

            @endif

        </h5>

        <div class="d-flex gap-2 flex-wrap">

            @if($appointment->status == 'pending')

                <form action="{{ route('admin.appointments.updateStatus',$appointment) }}" method="POST">

                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="status" value="approved">

                    <button class="btn btn-success">
                        Confirm Appointment
                    </button>

                </form>

            @endif


            @if($appointment->status == 'approved')

                <form action="{{ route('admin.appointments.updateStatus',$appointment) }}" method="POST">

                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="status" value="completed">

                    <button class="btn btn-primary">
                        Mark Completed
                    </button>

                </form>

            @endif


            @if($appointment->status != 'cancelled' && $appointment->status != 'completed')

                <form action="{{ route('admin.appointments.updateStatus',$appointment) }}" method="POST">

                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="status" value="cancelled">

                    <button class="btn btn-danger">
                        Cancel Appointment
                    </button>

                </form>

            @endif

        </div>

    </div>
</div>

</main>

@endsection