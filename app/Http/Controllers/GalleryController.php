<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Member;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $galleries = Gallery::with('member')->get();
        return view('galleries.index', compact('galleries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $members = Member::all();
        return view('galleries.create', compact('members'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $gambar = null;

        if ($request->hasFile('gambar')) {

        $file = $request->file('gambar');

        $gambar = time().'_'.$file->getClientOriginalName();

        $file->move(public_path('uploads'), $gambar);

        }

        Gallery::create([
            'member_id' => $request->member_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambar
        ]);

        return redirect('/galleries');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $gallery = Gallery::findOrFail($id);
        $members = Member::all();

        return view('galleries.edit', compact('gallery', 'members'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $gallery = Gallery::findOrFail($id);

        $gambar = $gallery->gambar;

        if ($request->hasFile('gambar')) {

        $file = $request->file('gambar');

        $gambar = time().'_'.$file->getClientOriginalName();

        $file->move(public_path('uploads'), $gambar);

        }

        $gallery->update([
            'member_id' => $request->member_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambar
        ]);

        return redirect('/galleries');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $gallery = Gallery::findOrFail($id);
        $gallery->delete();

        return redirect('/galleries');
    }
}
