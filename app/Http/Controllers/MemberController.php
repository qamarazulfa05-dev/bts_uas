<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $members = Member::all();
        return view('members.index', compact('members'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('members.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $foto = null;

        if ($request->hasFile('foto')) {

        $file = $request->file('foto');

        $foto = time().'_'.$file->getClientOriginalName();

        $file->move(public_path('uploads'), $foto);
        }
    
        Member::create([
            'nama' => $request->nama,
            'posisi' => $request->posisi,
            'umur' => $request->umur,
            'foto' => $foto
        ]);

        return redirect('/members');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $member = Member::findOrFail($id);
        return view('members.show', compact('member'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $member = Member::findOrFail($id);
        return view('members.edit', compact('member'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
    
        $member = Member::findOrFail($id);

        $foto = $member->foto;

        if ($request->hasFile('foto')) {

        $file = $request->file('foto');

        $foto = time().'_'.$file->getClientOriginalName();

        $file->move(public_path('uploads'), $foto);
        }
    
        $member->update([
            'nama' => $request->nama,
            'posisi' => $request->posisi,
            'umur' => $request->umur,
            'foto' => $foto
        ]);

        return redirect('/members');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $member = Member::findOrFail($id);
        $member->delete();

        return redirect('/members');
    }
}
