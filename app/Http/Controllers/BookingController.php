<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email',
            'kamar' => 'required',
            'check_in' => 'required',
            'check_out' => 'required',
        ]);

        Booking::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'kamar' => $request->kamar,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
        ]);

        return redirect()->back()->with('success', 'Booking berhasil!');
    }
}