<?php

namespace App\Http\Controllers;

use App\Models\Reservation;

class ReportController extends Controller
{
    public function index()
    {
        $reservations = Reservation::all();

        return view('admin.laporan.index', compact('reservations'));
    }
}