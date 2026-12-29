<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Seat;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'users'        => User::count(),
            'seats'        => Seat::count(),
            'active_seats' => Seat::where('status', 'active')->count(),
            'bookings'     => Booking::count(),
        ];

        // with() eager-loads the relations so we don't run one query per row.
        $recentBookings = Booking::with(['user', 'seat'])->latest()->take(5)->get();

        return view('dashboard', compact('stats', 'recentBookings'));
    }
}
