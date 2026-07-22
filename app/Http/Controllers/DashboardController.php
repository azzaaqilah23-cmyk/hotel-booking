<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Dashboard Admin
        if (Auth::user()->role == 'admin') {

            $totalKamar = Room::count();
            $totalReservasi = Reservation::count();
            $reservations = Reservation::latest()->take(5)->get();

            return view('admin.dashboard', compact(
                'totalKamar',
                'totalReservasi',
                'reservations'
            ));
        }

        // Dashboard User
        $reservations = Reservation::latest()->get();

        return view('user.dashboard', compact('reservations'));
    }
}