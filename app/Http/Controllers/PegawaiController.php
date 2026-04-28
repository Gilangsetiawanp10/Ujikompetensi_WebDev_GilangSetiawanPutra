<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai; 

class PegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pegawai = Pegawai::all(); 
        return view('pegawai.data-pegawai', compact('pegawai')); 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pegawai.data-pegawai');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|numeric|digits:10|unique:pegawai', 
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'jenis_kelamin' => 'required|string',
            'tgl_lahir' => 'required|date',
            'telp' => 'required|string|max:15',
            'jabatan' => 'required|string|max:255',
        ]);

        Pegawai::create($request->all()); 

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pegawai = Pegawai::findOrFail($id);
        return view('pegawai.detail-pegawai', compact('pegawai'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pegawai = Pegawai::findOrFail($id);
        return view('pegawai.edit-pegawai', compact('pegawai'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
             'nip' => 'required|numeric|digits:10|unique:pegawai',
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255', 
            'jenis_kelamin' => 'required|string',
            'tgl_lahir' => 'required|date',
            'telp' => 'required|string|max:15',
            'jabatan' => 'required|string|max:255',
        ]);

        $pegawai = Pegawai::findOrFail($id); 
        $pegawai->update($request->all()); 

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil diperbarui.'); 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $pegawai->delete();

        return redirect()->route('pegawai.index')->with('hapus', 'Data pegawai berhasil dihapus.'); 
    }
}
