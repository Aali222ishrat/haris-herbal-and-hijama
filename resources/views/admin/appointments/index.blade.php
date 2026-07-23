@extends('admin.layout')

@section('title','Appointments')

@section('content')

<main class="ad-main">

    <div class="ad-content">

        <!-- Page Heading -->

        <div class="ad-page-head d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2>Appointment Management</h2>

                <small>
                    Manage patient appointments.
                </small>

            </div>

            <div>

                <button class="ad-btn gold">

                    <i class="fa-solid fa-calendar-check"></i>

                    Total Appointments : {{ $totalAppointments }}

                </button>

            </div>

        </div>

        <!-- Statistics -->

        <div class="row g-3 mb-4">

            <div class="col-md-3">

                <div class="ad-stat">

                    <div class="icon green">

                        <i class="fa-solid fa-calendar-days"></i>

                    </div>

                    <div class="label">

                        Total

                    </div>

                    <div class="value">

                        {{ $totalAppointments }}

                    </div>

                </div>

            </div>

            <div class="col-md-3">

                <div class="ad-stat">

                    <div class="icon orange">

                        <i class="fa-solid fa-hourglass-half"></i>

                    </div>

                    <div class="label">

                        Pending

                    </div>

                    <div class="value">

                        {{ $pendingAppointments }}

                    </div>

                </div>

            </div>

            <div class="col-md-3">

                <div class="ad-stat">

                    <div class="icon blue">

                        <i class="fa-solid fa-circle-check"></i>

                    </div>

                    <div class="label">

                        Approved

                    </div>

                    <div class="value">

                        {{ $approvedAppointments }}

                    </div>

                </div>

            </div>

            <div class="col-md-3">

                <div class="ad-stat">

                    <div class="icon red">

                        <i class="fa-solid fa-circle-xmark"></i>

                    </div>

                    <div class="label">

                        Cancelled

                    </div>

                    <div class="value">

                        {{ $cancelledAppointments }}

                    </div>

                </div>

            </div>

        </div>

        <!-- Search Card -->

<div class="card shadow-sm mb-4">

    <div class="card-body">

        <form method="GET" action="{{ route('admin.appointments.index') }}">

            <div class="row">

                <div class="col-md-10">

                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Search Patient Name or Phone..."
                           value="{{ request('search') }}">

                </div>

                <div class="col-md-2">

                    <button class="btn btn-success w-100">

                        <i class="fa-solid fa-magnifying-glass"></i>

                        Search

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

<!-- Appointment Table -->

<div class="card shadow-sm">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h5 class="mb-0">

            Appointment List

        </h5>

        <span class="badge bg-success">

            {{ $appointments->total() }} Appointments

        </span>

    </div>

    <div class="card-body table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-success">

                <tr>

                    <th>#</th>

                    <th>Patient</th>

                    <th>Phone</th>

                    <th>Department</th>

                    <th>Date</th>

                    <th>Time</th>

                    <th>Status</th>

                    <th width="160">Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($appointments as $appointment)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>

                        <strong>{{ $appointment->patient_name }}</strong>

                    </td>

                    <td>{{ $appointment->phone }}</td>

                    <td>{{ $appointment->department }}</td>

                    <td>{{ date('d M Y', strtotime($appointment->appointment_date)) }}</td>

                    <td>{{ $appointment->appointment_time }}</td>

                    <td>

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

                    </td>

                    <td>

                        <a href="{{ route('admin.appointments.show',$appointment->id) }}"
                           class="btn btn-sm btn-info">

                            <i class="fa-solid fa-eye"></i>

                        </a>

                        <a href="{{ route('admin.appointments.edit',$appointment->id) }}"
                           class="btn btn-sm btn-primary">

                            <i class="fa-solid fa-pen"></i>

                        </a>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="8" class="text-center">

                        No Appointments Found.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

        <div class="mt-3">

            {{ $appointments->links() }}

        </div>

    </div>

</div>

        {{-- Search Bar --}}
        {{-- Appointment Table --}}
        {{-- Pagination --}}

    </div>

</main>

@endsection