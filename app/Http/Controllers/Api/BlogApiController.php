<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;

class BlogApiController extends Controller
{
    // Menampilkan semua blog
    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'Data blog berhasil diambil',
            'data' => Blog::latest()->get()
        ]);
    }

    // Menampilkan detail blog
    public function show($id)
    {
        $blog = Blog::findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail blog',
            'data' => $blog
        ]);
    }

    // Menambah blog
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'gambar' => 'required',
            'deskripsi' => 'required',
        ]);

        $blog = Blog::create([
            'judul' => $request->judul,
            'gambar' => $request->gambar,
            'deskripsi' => $request->deskripsi,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Blog berhasil ditambahkan',
            'data' => $blog
        ], 201);
    }

    // Mengubah blog
    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);

        $blog->update([
            'judul' => $request->judul,
            'gambar' => $request->gambar,
            'deskripsi' => $request->deskripsi,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Blog berhasil diperbarui',
            'data' => $blog
        ]);
    }

    // Menghapus blog
    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->delete();

        return response()->json([
            'success' => true,
            'message' => 'Blog berhasil dihapus'
        ]);
    }
}