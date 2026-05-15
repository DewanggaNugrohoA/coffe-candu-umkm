<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gallery;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::all();

        return view('admin.galleries.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.galleries.create');
    }

    public function store(Request $request)
    {
        $gambar = null;

        if ($request->hasFile('gambar')) {

            $gambar = $request->file('gambar')->store('galleries', 'public');
        }

        Gallery::create([
            'judul' => $request->judul,
            'gambar' => $gambar,
        ]);

        return redirect('/admin/galleries');
    }

    public function edit($id)
    {
        $gallery = Gallery::findOrFail($id);

        return view('admin.galleries.edit', compact('gallery'));
    }

    public function update(Request $request, $id)
    {
        $gallery = Gallery::findOrFail($id);

        $gambar = $gallery->gambar;

        if ($request->hasFile('gambar')) {

            $gambar = $request->file('gambar')->store('galleries', 'public');
        }

        $gallery->update([
            'judul' => $request->judul,
            'gambar' => $gambar,
        ]);

        return redirect('/admin/galleries');
    }

    public function destroy($id)
    {
        $gallery = Gallery::findOrFail($id);

        $gallery->delete();

        return redirect('/admin/galleries');
    }
}