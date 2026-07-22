<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    
    public function home()
    {
        $rooms = Room::latest()->take(3)->get();

        return view('index', compact('rooms'));
    }

    public function guestRooms()
    {
        $rooms = Room::all();

        return view('rooms', compact('rooms'));
    }

    public function index()
    {
        $rooms = Room::all();

        return view('admin.rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('admin.rooms.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kamar' => 'required',
            'tipe'       => 'required',
            'harga'      => 'required|numeric',
            'gambar'     => 'required',
            'status'     => 'required',
        ]);

        Room::create([
            'nama_kamar' => $request->nama_kamar,
            'tipe'       => $request->tipe,
            'harga'      => $request->harga,
            'gambar'     => $request->gambar,
            'status'     => $request->status,
        ]);

        return redirect()->route('admin.rooms')
            ->with('success', 'Data kamar berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $room = Room::findOrFail($id);

        return view('admin.rooms.edit', compact('room'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kamar' => 'required',
            'tipe'       => 'required',
            'harga'      => 'required|numeric',
            'gambar'     => 'required',
            'status'     => 'required',
        ]);

        $room = Room::findOrFail($id);

        $room->update([
            'nama_kamar' => $request->nama_kamar,
            'tipe'       => $request->tipe,
            'harga'      => $request->harga,
            'gambar'     => $request->gambar,
            'status'     => $request->status,
        ]);

        return redirect()->route('admin.rooms')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $room = Room::findOrFail($id);

        if ($room->gambar && Storage::disk('public')->exists('images/' . $room->gambar)) {
            Storage::disk('public')->delete('images/' . $room->gambar);
        }

        $room->delete();

        return redirect()->route('admin.rooms')
            ->with('success', 'Data kamar berhasil dihapus.');
    }
}