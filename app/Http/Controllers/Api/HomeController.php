<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Room;

class HomeController extends Controller
{
    public function index()
    {
        $rooms = Room::latest()->take(3)->get();

        return response()->json([
            'status' => true,
            'message' => 'Data Home berhasil diambil',
            'data' => [
                'rooms' => $rooms
            ]
        ]);
    }
}