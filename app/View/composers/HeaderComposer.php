<?php

namespace App\View\Composers;

use Illuminate\View\View;
use App\Models\Category;
use App\Models\WebsiteSetting;
use App\Models\Cart;
use App\Models\AdminNotification;

class HeaderComposer
{
    public function compose(View $view)
    {
        $setting = WebsiteSetting::first();

        $categories = Category::with('subcategories')
            ->where('status', 1)
            ->orderBy('name')
            ->get();

        $cartCount = Cart::where('session_id', session()->getId())
            ->sum('quantity');

        $notifications = AdminNotification::latest()
            ->take(5)
            ->get();

        $unreadNotifications = AdminNotification::where('is_read', false)
            ->count();

        $view->with([
            'setting'               => $setting,
            'categories'            => $categories,
            'cartCount'             => $cartCount,
            'notifications'         => $notifications,
            'unreadNotifications'   => $unreadNotifications,
        ]);
    }
}