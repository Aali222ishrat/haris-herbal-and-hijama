<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WebsiteSetting;


class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $setting = WebsiteSetting::first();

    return view('admin.settings.index', compact('setting'));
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
   public function update(Request $request, $id)
{
    $request->validate([
        'phone'      => 'required|max:20',
        'email'      => 'required|email|max:255',
        'address'    => 'required|max:500',

        'facebook'   => 'nullable|url',
        'facebook2'  => 'nullable|url',

        'instagram'  => 'nullable|url',

        'tiktok'     => 'nullable|url',
        'tiktok2'    => 'nullable|url',

        'youtube'    => 'nullable|url',
        'whatsapp'   => 'nullable|url',
    ]);

    WebsiteSetting::updateOrCreate(
        ['id' => 1],
        [
            'phone'      => $request->phone,
            'email'      => $request->email,
            'address'    => $request->address,

            'facebook'   => $request->facebook,
            'facebook2'  => $request->facebook2,

            'instagram'  => $request->instagram,

            'tiktok'     => $request->tiktok,
            'tiktok2'    => $request->tiktok2,

            'youtube'    => $request->youtube,
            'whatsapp'   => $request->whatsapp,
        ]
    );

    return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Website settings updated successfully.');
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
