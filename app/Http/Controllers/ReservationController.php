<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    // Menampilkan semua data reservasi
    public function index()
    {
        $reservations = Reservation::all();

        return view('admin.reservations.index', compact('reservations'));
    }

    // Menyimpan booking dari user
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email',
            'kamar' => 'required',
            'check_in' => 'required|date',
            'check_out' => 'required|date',
        ]);

        Reservation::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'kamar' => $request->kamar,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'status' => 'Pending',
        ]);

        return redirect()->route('rooms.page')
                 ->with('success', 'Reservasi berhasil dibuat.');
    }
    
    // Mengubah status reservasi
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Pending,Check In,Check Out,Selesai',
        ]);

        $reservation = Reservation::findOrFail($id);

        $reservation->status = $request->status;
        $reservation->save();

        return redirect()->back()->with('success', 'Status berhasil diubah.');
    }
}