@extends('admin.layout')

@section('title','Update Appointment')

@section('content')

<main class="ad-main">

    <div class="ad-content">

        <div class="card shadow-sm">

            <div class="card-header">

                <h4>

                    Update Appointment

                </h4>

            </div>

            <div class="card-body">

                <form action="{{ route('admin.appointments.update',$appointment->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">

                        <label class="form-label">

                            Patient

                        </label>

                        <input type="text" class="form-control" value="{{ $appointment->patient_name }}" readonly>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">

                            Appointment Status

                        </label>

                        <select name="status" class="form-select">

                            <option value="pending" {{ $appointment->status=='pending'?'selected':'' }}>

                                Pending

                            </option>

                            <option value="approved" {{ $appointment->status=='approved'?'selected':'' }}>

                                Approved

                            </option>

                            <option value="completed" {{ $appointment->status=='completed'?'selected':'' }}>

                                Completed

                            </option>

                            <option value="cancelled" {{ $appointment->status=='cancelled'?'selected':'' }}>

                                Cancelled

                            </option>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">

                            Doctor Notes

                        </label>

                        <textarea name="doctor_notes" rows="6" class="form-control"
                            placeholder="Write doctor notes...">{{ $appointment->doctor_notes }}</textarea>

                    </div>

                    <button class="btn btn-success">

                        <i class="fa-solid fa-floppy-disk"></i>

                        Save Changes

                    </button>

                    <a href="{{ route('admin.appointments.index') }}" class="btn btn-secondary">

                        Back

                    </a>

                </form>

            </div>

        </div>

    </div>

</main>

@endsection