<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ClinicPayment;
use App\Models\Appointment;



class ClinicPaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $payments = ClinicPayment::with('appointment')
                    ->latest()
                    ->paginate(10);

    return view('admin.clinic-payments.index', compact('payments'));
}
    /**
     * Show the form for creating a new resource.
     */
   public function create()
{
    $appointments = \App\Models\Appointment::whereIn('status', [
        'approved',
        'completed'
    ])->get();

    return view('admin.clinic-payments.create', compact('appointments'));
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'appointment_id'   => 'required|exists:appointments,id',
        'amount'           => 'required|numeric|min:1',
        'payment_method'   => 'required',
        'payment_status'   => 'required',
        'notes'            => 'nullable'
    ]);

    $lastPayment = \App\Models\ClinicPayment::latest()->first();

    $nextId = $lastPayment ? ($lastPayment->id + 1) : 1;

    $invoiceNo = 'CP-' . str_pad($nextId, 6, '0', STR_PAD_LEFT);

    $alreadyPaid = ClinicPayment::where('appointment_id', $request->appointment_id)->exists();

if ($alreadyPaid) {

    return back()
        ->withInput()
        ->with('error', 'Payment for this appointment already exists.');

}

    \App\Models\ClinicPayment::create([

        'appointment_id'  => $request->appointment_id,

        'invoice_no'      => $invoiceNo,

        'amount'          => $request->amount,

        'payment_method'  => $request->payment_method,

        'status' => $request->payment_status,

        'notes'           => $request->notes,

        'paid_at' => $request->payment_status == 'paid'
                        ? now()
                        : null

    ]);

    return redirect()
        ->route('admin.clinic-payments.index')
        ->with('success', 'Clinic payment added successfully.');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function receipt(ClinicPayment $clinicPayment)
{
    $clinicPayment->load('appointment');

    return view(
        'admin.clinic-payments.receipt',
        compact('clinicPayment')
    );
}
}
