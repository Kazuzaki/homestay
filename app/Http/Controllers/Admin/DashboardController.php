<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Homestay;
use App\Models\Booking;
use App\Models\User;
use App\Models\Payment;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_homestays' => Homestay::count(),
            'today_bookings' => Booking::whereDate('created_at', today())->count(),
            'total_users' => User::where('role', 'customer')->count(),
            'monthly_revenue' => Payment::where('status', 'success')
                ->whereMonth('created_at', now()->month)
                ->sum('amount')
        ];

        $recentBookings = Booking::with(['user', 'room.homestay'])
            ->latest()
            ->take(10)      
            ->get();

        $revenueChartData = [
            'labels' => [],
            'data' => []
        ];

        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $revenueChartData['labels'][] = $date->format('d/m');
            $revenueChartData['data'][] = Payment::where('status', 'success')
                ->whereDate('created_at', $date)
                ->sum('amount');
        }

        $bookingStatusData = [
            Booking::where('booking_status', 'pending')->count(),
            Booking::where('booking_status', 'confirmed')->count(),
            Booking::where('booking_status', 'checked_in')->count(),
            Booking::where('booking_status', 'checked_out')->count(),
            Booking::where('booking_status', 'cancelled')->count(),
        ];

        return view('admin.dashboard', compact(
            'stats',
            'recentBookings',
            'revenueChartData',
            'bookingStatusData'
        ));
    }
}