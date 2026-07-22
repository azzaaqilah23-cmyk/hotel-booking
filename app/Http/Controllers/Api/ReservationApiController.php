<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationApiController extends Controller
{
    // Menampilkan semua reservasi
    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'Data reservasi berhasil diambil',
            'data' => Reservation::all()
        ]);
    }

    // Menampilkan detail reservasi
    public function show($id)
    {
        return response()->json([
            'success' => true,
            'message' => 'Detail reservasi berhasil diambil',
            'data' => Reservation::findOrFail($id)
        ]);
    }

    // Menambah reservasi
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email',
            'kamar' => 'required',
            'check_in' => 'required|date',
            'check_out' => 'required|date',
        ]);

        $reservation = Reservation::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'kamar' => $request->kamar,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'status' => 'Pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Reservasi berhasil ditambahkan',
            'data' => $reservation
        ]);
    }

    // Update status reservasi
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Pending,Check In,Check Out,Selesai',
        ]);

        $reservation = Reservation::findOrFail($id);
        $reservation->status = $request->status;
        $reservation->save();

        return response()->json([
            'success' => true,
            'message' => 'Status reservasi berhasil diubah',
            'data' => $reservation
        ]);
    }

    // Hapus reservasi
    public function destroy($id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Reservasi berhasil dihapus'
        ]);
    }
}