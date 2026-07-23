<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Appointment;


class HijamaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
   $bookings = Appointment::where('appointment_type', 'Hijama Therapy')
                    ->latest()
                    ->paginate(10);

    return view('admin.hijama.index', compact('bookings'));
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    

public function show(Appointment $booking)
{
    return view('admin.hijama.show', compact('booking'));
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
}
