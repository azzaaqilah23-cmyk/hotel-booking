<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class AdminBlogController extends Controller
{
    
    public function index()
    {
        $blogs = Blog::latest()->get();

        return view('admin.blog.index', compact('blogs'));
    }

    // Menampilkan form tambah blog
    public function create()
    {
        return view('admin.blog.create');
    }

    // Menyimpan blog baru
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'gambar' => 'required',
            'deskripsi' => 'required',
        ]);

        Blog::create([
            'judul' => $request->judul,
            'gambar' => $request->gambar,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('admin.blog')
                         ->with('success', 'Blog berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $blog = Blog::findOrFail($id);

        return view('admin.blog.edit', compact('blog'));
    }

    // Mengupdate blog
    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);

        $request->validate([
            'judul' => 'required',
            'gambar' => 'required',
            'deskripsi' => 'required',
        ]);

        $blog->update([
            'judul' => $request->judul,
            'gambar' => $request->gambar,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('admin.blog')
                         ->with('success', 'Blog berhasil diubah.');
    }

    // Menghapus blog
    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);

        $blog->delete();

        return redirect()->route('admin.blog')
                         ->with('success', 'Blog berhasil dihapus.');
    }
}