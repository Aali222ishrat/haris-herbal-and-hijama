@extends('admin.layout')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Hijama Bookings</h3>
            <p class="text-muted mb-0">
                Manage all Hijama therapy appointments.
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm border-0">

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>
                            <th>#</th>
                            <th>Patient</th>
                            <th>Phone</th>
                            <th>Treatment</th>
                            <th>Body Area</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th width="160">Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($bookings as $booking)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong>{{ $booking->patient_name }}</strong>
                            </td>

                            <td>{{ $booking->phone }}</td>

                            <td>{{ $booking->hijama_treatment }}</td>

                            <td>{{ $booking->body_area }}</td>

                            <td>{{ $booking->appointment_date }}</td>

                            <td>{{ $booking->appointment_time }}</td>

                            <td>

                                @if($booking->status=='pending')
                                    <span class="badge bg-warning">Pending</span>

                                @elseif($booking->status=='approved')
                                    <span class="badge bg-primary">Approved</span>

                                @elseif($booking->status=='completed')
                                    <span class="badge bg-success">Completed</span>

                                @else
                                    <span class="badge bg-danger">Cancelled</span>
                                @endif

                            </td>

                            <td>

                                <a href="{{ route('admin.hijama.show',$booking->id) }}"
    class="btn btn-sm btn-primary">
    <i class="fa fa-eye"></i>
</a>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="9" class="text-center py-5">

                                No Hijama Bookings Found.

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <div class="mt-4">

        {{ $bookings->links() }}

    </div>

</div>

@endsection