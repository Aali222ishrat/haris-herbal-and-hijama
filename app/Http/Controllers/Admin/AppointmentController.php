<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Appointment;

class AppointmentController extends Controller
{
   public function index(Request $request)
{
    $query = Appointment::query();

    if ($request->filled('search')) {

        $query->where(function ($q) use ($request) {

            $q->where('patient_name','like','%'.$request->search.'%')
              ->orWhere('phone','like','%'.$request->search.'%');

        });

    }

    $appointments = Appointment::where('appointment_type', '!=', 'Hijama Therapy')
                ->latest()
                ->paginate(10);

    $totalAppointments = Appointment::count();

    $pendingAppointments = Appointment::where('status','pending')->count();

    $approvedAppointments = Appointment::where('status','approved')->count();

    $completedAppointments = Appointment::where('status','completed')->count();

    $cancelledAppointments = Appointment::where('status','cancelled')->count();

    return view('admin.appointments.index', compact(

        'appointments',

        'totalAppointments',

        'pendingAppointments',

        'approvedAppointments',

        'completedAppointments',

        'cancelledAppointments'

    ));
}

    public function store(Request $request)
    {
        $request->validate([

            'patient_name'      => 'required|max:255',

            'age'               => 'required|integer|min:1',

            'gender'            => 'required',

            'phone'             => 'required|max:20',

            'email'             => 'nullable|email',

            'appointment_type'  => 'required',

            'department'        => 'required',

            'appointment_date'  => 'required|date',

            'appointment_time'  => 'required',

            'problem'           => 'required',

        ]);

        Appointment::create([

            'patient_name'      => $request->patient_name,

            'age'               => $request->age,

            'gender'            => $request->gender,

            'phone'             => $request->phone,

            'email'             => $request->email,

            'appointment_type'  => $request->appointment_type,

            'department'        => $request->department,

            'appointment_date'  => $request->appointment_date,

            'appointment_time'  => $request->appointment_time,

            'problem'           => $request->problem,

            'status'            => 'pending',

        ]);

        return redirect()
                ->back()
                ->with('success','Appointment booked successfully.');
    }

    public function show(string $id)
{
    $appointment = Appointment::findOrFail($id);

    return view(
        'admin.appointments.show',
        compact('appointment')
    );
}

public function edit(string $id)
{
    $appointment = Appointment::findOrFail($id);

    return view(
        'admin.appointments.edit',
        compact('appointment')
    );
}

public function update(Request $request, string $id)
{
    $request->validate([

        'status' => 'required',

        'doctor_notes' => 'nullable|string',

    ]);

    $appointment = Appointment::findOrFail($id);

    $appointment->update([

        'status' => $request->status,

        'doctor_notes' => $request->doctor_notes,

    ]);

    return redirect()
            ->route('admin.appointments.index')
            ->with('success','Appointment updated successfully.');
}

public function updateStatus(Request $request, Appointment $appointment)
{
    $request->validate([
    'status' => 'required|in:pending,approved,completed,cancelled',
]);

    $appointment->update([
        'status' => $request->status,
    ]);

    return redirect()
        ->back()
        ->with('success', 'Appointment status updated successfully.');
}
}