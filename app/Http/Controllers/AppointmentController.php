<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Category;
use App\Models\WebsiteSetting;

class AppointmentController extends Controller
{
    // Appointment Form
    public function index()
    {
        $setting = WebsiteSetting::first();

        $categories = Category::with('subcategories')
                        ->where('status',1)
                        ->orderBy('name')
                        ->get();

        return view('appointment', compact(
            'setting',
            'categories'
        ));
    }

    // Save Appointment
    public function store(Request $request)
    {
        $request->validate([
    'patient_name' => 'required|string|min:3|max:100',

    'age' => 'required|integer|min:1|max:120',

    'gender' => 'required|in:Male,Female',

    'phone' => 'required|digits_between:10,15',

    'email' => 'nullable|email|max:100',

    'appointment_type' => 'required',

    'department' => 'required_unless:appointment_type,Hijama Therapy',

    'appointment_date' => 'required|date|after_or_equal:today',

    'appointment_time' => 'required',

    'problem' => 'required|string|min:10|max:1000',
    'hijama_treatment' => 'required_if:appointment_type,Hijama Therapy',
     'body_area' => 'required_if:appointment_type,Hijama Therapy',
]);

        Appointment::create([

            'patient_name'      => $request->patient_name,
            'age'               => $request->age,
            'gender'            => $request->gender,
            'phone'             => $request->phone,
            'email'             => $request->email,
            'appointment_type'  => $request->appointment_type,
            'department' => $request->appointment_type == 'Hijama Therapy'
    ? 'Hijama'
    : $request->department,
            'appointment_date'  => $request->appointment_date,
            'appointment_time'  => $request->appointment_time,
            'problem'           => $request->problem,
            'status'            => 'pending',
            'hijama_treatment' => $request->hijama_treatment,
'body_area'        => $request->body_area,

        ]);

        return redirect()
            ->route('appointment')
            ->with('success','Appointment booked successfully.');
    }
}