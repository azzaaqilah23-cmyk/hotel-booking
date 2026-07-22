<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{

    public function index()
    {
        $blogs = Blog::latest()->get();

        return view('blog.index', compact('blogs'));
    }

    public function admin()
    {
        $blogs = Blog::all();

        return view('admin.blog.index', compact('blogs'));
    }

    public function create()
    {
        return view('admin.blog.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'=>'required',
            'gambar'=>'required|image',
            'deskripsi'=>'required'
        ]);

        $gambar = $request->file('gambar')->store('blog','public');

        Blog::create([
            'judul'=>$request->judul,
            'gambar'=>$gambar,
            'deskripsi'=>$request->deskripsi
        ]);

        return redirect()->route('admin.blog');
    }

}