<?php

namespace App\Http\Controllers;

use App\Models\Tahun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TahunController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tahuns = Tahun::orderBy('order')->get();
        return view('tahun.index', compact('tahuns'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tahun.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tahun'  => 'required|string|max:20|unique:tahuns,nama_tahun',
            'order'       => 'required|integer|unique:tahuns,order',
            'logo'        => 'nullable|image|max:2048',
            'background'  => 'nullable|image|max:4096',
            'timeline'    => 'nullable|string'
        ]);

        $data = $request->only(['tahun', 'order', 'timeline']);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        if ($request->hasFile('background')) {
            $data['background'] = $request->file('background')->store('backgrounds', 'public');
        }

        Tahun::create($data);

        return redirect()->route('tahun.index')->with('success', 'Berhasil Mengunggah');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tahun $tahun)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tahun $tahun)
    {
        return view('tahun.edit', compact('tahun'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tahun $tahun)
    {
        $request->validate([
            'nama_tahun'  => 'required|string|max:20|unique:tahuns,nama_tahun,' . $tahun->id,
            'order'       => 'required|integer|unique:tahuns,order,' . $tahun->id,
            'logo'        => 'nullable|image|max:2048',
            'background'  => 'nullable|image|max:4096',
            'timeline'    => 'nullable|string'
        ]);

        $data = $request->only(['nama_tahun', 'order', 'timeline']);

        if ($request->hasFile('logo')) {
            if ($tahun->logo) Storage::disk('public')->delete($tahun->logo);
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        if ($request->hasFile('background')) {
            if ($tahun->background) Storage::disk('public')->delete($tahun->background);
            $data['background'] = $request->file('background')->store('backgrounds', 'public');
        }

        $tahun->update($data);

        return redirect()->route('tahun.index')->with('success', 'Tahun berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tahun $tahun)
    {
        // opsional hapus file gambar dari storage
        if ($tahun->logo) Storage::disk('public')->delete($tahun->logo);
        if ($tahun->background) Storage::disk('public')->delete($tahun->background);

        $tahun->delete();

        return redirect()->route('tahun.index')->with('success', 'Tahun berhasil dihapus.');
    }
}
