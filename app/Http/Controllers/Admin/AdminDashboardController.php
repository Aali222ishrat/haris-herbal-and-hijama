<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Review;
use App\Models\ClinicPayment;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // ====================================
        // Ecommerce Revenue
        // ====================================

        $pendingReviews = Review::where('approved',0)->count();

$totalReviews = Review::count();

$averageRating = round(
    Review::where('approved',1)->avg('rating') ?? 0,
    1
);

        $ecommerceRevenue = Order::where('payment_status', 'paid')
            ->sum('total');

        // ====================================
        // Clinic Revenue
        // ====================================

        $clinicRevenue = ClinicPayment::where('status', 'paid')
            ->sum('amount');

        // ====================================
        // Total Business Revenue
        // ====================================

        $totalBusinessRevenue = $ecommerceRevenue + $clinicRevenue;

        // ====================================
        // Today's Ecommerce Revenue
        // ====================================

        $todayEcommerceRevenue = Order::whereDate('created_at', today())
            ->where('payment_status', 'paid')
            ->sum('total');

        // ====================================
        // Today's Clinic Revenue
        // ====================================

        $todayClinicRevenue = ClinicPayment::whereDate('paid_at', today())
            ->where('status', 'paid')
            ->sum('amount');

        // ====================================
        // Today's Total Revenue
        // ====================================

        $todayRevenue = $todayEcommerceRevenue + $todayClinicRevenue;

        // ====================================
        // Monthly Ecommerce Revenue
        // ====================================

        $monthlyRevenue = [];

        for ($month = 1; $month <= 12; $month++) {

            $monthlyRevenue[] = Order::whereYear('created_at', now()->year)
                ->whereMonth('created_at', $month)
                ->where('payment_status', 'paid')
                ->sum('total');
        }

        // ====================================
        // Monthly Clinic Revenue
        // ====================================

        $monthlyClinicRevenue = [];

        for ($month = 1; $month <= 12; $month++) {

            $monthlyClinicRevenue[] = ClinicPayment::whereYear('paid_at', now()->year)
                ->whereMonth('paid_at', $month)
                ->where('status', 'paid')
                ->sum('amount');
        }

        // ====================================
        // Monthly Total Revenue
        // ====================================

        $monthlyTotalRevenue = [];

        for ($i = 0; $i < 12; $i++) {

            $monthlyTotalRevenue[] =
                $monthlyRevenue[$i] +
                $monthlyClinicRevenue[$i];
        }

        // ====================================
        // Doughnut Chart
        // ====================================

        $revenueDistribution = [
            $ecommerceRevenue,
            $clinicRevenue
        ];

        return view('admin.dashboard', compact(
            'ecommerceRevenue',
            'clinicRevenue',
            'totalBusinessRevenue',
            'todayRevenue',
            'monthlyRevenue',
            'monthlyClinicRevenue',
            'monthlyTotalRevenue',
            'revenueDistribution',
             'pendingReviews',
             'totalReviews',

             'averageRating'
        ));
    }
}