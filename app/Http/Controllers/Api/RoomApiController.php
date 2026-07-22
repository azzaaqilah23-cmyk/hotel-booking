<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;

class RoomApiController extends Controller
{
    // Menampilkan semua data kamar
    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'Data kamar berhasil diambil',
            'data' => Room::all()
        ]);
    }

    // Menampilkan 3 kamar terbaru (Home)
    public function home()
    {
        $rooms = Room::latest()->take(3)->get();

        return response()->json([
            'success' => true,
            'message' => 'Data Home berhasil diambil',
            'data' => $rooms
        ]);
    }

    // Menampilkan detail satu kamar
    public function show($id)
    {
        $room = Room::findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail kamar',
            'data' => $room
        ]);
    }

    // Menambah data kamar
    public function store(Request $request)
    {
        $request->validate([
            'nama_kamar' => 'required',
            'tipe'       => 'required',
            'harga'      => 'required|numeric',
            'gambar'     => 'required',
            'status'     => 'required',
        ]);

        $room = Room::create([
            'nama_kamar' => $request->nama_kamar,
            'tipe'       => $request->tipe,
            'harga'      => $request->harga,
            'gambar'     => $request->gambar,
            'status'     => $request->status,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data kamar berhasil ditambahkan',
            'data' => $room
        ], 201);
    }

    // Mengubah data kamar
    public function update(Request $request, $id)
    {
        $room = Room::findOrFail($id);

        $room->update([
            'nama_kamar' => $request->nama_kamar,
            'tipe'       => $request->tipe,
            'harga'      => $request->harga,
            'gambar'     => $request->gambar,
            'status'     => $request->status,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data kamar berhasil diperbarui',
            'data' => $room
        ]);
    }

    // Menghapus data kamar
    public function destroy($id)
    {
        $room = Room::findOrFail($id);
        $room->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data kamar berhasil dihapus'
        ]);
    }
}