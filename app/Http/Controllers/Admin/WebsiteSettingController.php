<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;

class WebsiteSettingController extends Controller
{
    public function index()
    {
        $setting = WebsiteSetting::first();

        return view('admin.website-settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
         dd($request->all());
        $request->validate([
            'phone'   => 'nullable|string|max:20',
            'email'   => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'facebook' => 'nullable|url',
'facebook2' => 'nullable|url',
'instagram' => 'nullable|url',
'tiktok' => 'nullable|url',
'tiktok2' => 'nullable|url',
'youtube' => 'nullable|url',
'whatsapp' => 'nullable|url',
        ]);

        WebsiteSetting::updateOrCreate(
            ['id' => 1],
            [
                'phone'   => $request->phone,
                'email'   => $request->email,
                'address' => $request->address,
                'facebook' => $request->facebook,
    'facebook2' => $request->facebook2,

    'instagram' => $request->instagram,

    'tiktok' => $request->tiktok,
    'tiktok2' => $request->tiktok2,

    'youtube' => $request->youtube,
    'whatsapp' => $request->whatsapp,
            ]
        );

        return redirect()->back()->with('success', 'Website settings updated successfully.');
    }

    
}