<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = AdminNotification::latest()->paginate(20);

        return view('admin.notifications.index', compact('notifications'));
    }

    public function read(AdminNotification $notification)
    {
        
        $notification->update([
            'is_read' => true,
        ]);

        if ($notification->link) {
            return redirect($notification->link);
        }

        return back();
    }
    
}