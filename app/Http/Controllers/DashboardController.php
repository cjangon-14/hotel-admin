<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        // Today's date
        $today = now()->toDateString();

        // Occupancy metrics
        $totalRooms = Room::count();
        $occupiedRooms = Room::where('status', 'occupied')->count();
        $availableRooms = Room::where('status', 'vacant')->count();
        $occupancyRate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100, 1) : 0;

        // Today's arrivals
        $todaysArrivals = Booking::where('check_in_date', $today)
            ->where('status', 'confirmed')
            ->with(['guest', 'room'])
            ->get();

        // Today's departures
        $todaysDepartures = Booking::where('check_out_date', $today)
            ->where('status', 'checked_in')
            ->with(['guest', 'room'])
            ->get();

        // Room status summary
        $roomStatusSummary = Room::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status');

        // Revenue metrics (this month)
        $monthlyRevenue = Booking::where('status', '!=', 'cancelled')
            ->whereBetween('check_in_date', [
                now()->startOfMonth(),
                now()->endOfMonth()
            ])
            ->sum('total_price');

        // Recent bookings
        $recentBookings = Booking::with(['guest', 'room'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Pending housekeeping tasks
        $pendingTasks = \App\Models\HousekeepingTask::where('status', 'pending')
            ->with(['room', 'staff'])
            ->count();

        return Inertia::render('Dashboard', [
            'metrics' => [
                'totalRooms' => $totalRooms,
                'occupiedRooms' => $occupiedRooms,
                'availableRooms' => $availableRooms,
                'occupancyRate' => $occupancyRate,
                'monthlyRevenue' => $monthlyRevenue,
                'pendingTasks' => $pendingTasks,
            ],
            'todaysArrivals' => $todaysArrivals,
            'todaysDepartures' => $todaysDepartures,
            'roomStatusSummary' => $roomStatusSummary,
            'recentBookings' => $recentBookings,
        ]);
    }
}
