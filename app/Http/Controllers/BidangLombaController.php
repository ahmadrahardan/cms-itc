<?php

namespace App\Http\Controllers;

use App\Models\BidangLomba;
use App\Models\Tahun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BidangLombaController extends Controller
{
    public function index()
    {
        $tahun = Tahun::orderBy('order')->first();
        if (!$tahun) {
            return back()->with('error', 'Belum ada data tahun.');
        }

        $bidangLombas = $tahun->bidangLombas;
        return view('bidang-lomba.index', compact('bidangLombas', 'tahun'));
    }

    public function create()
    {
        $tahun = Tahun::orderBy('order')->first();
        return view('bidang-lomba.create', compact('tahun'));
    }

    public function store(Request $request)
    {
        $tahun = Tahun::orderBy('order')->first();

        $validated = $request->validate([
            'nama_bidang' => 'required|string|max:255',
            'image'       => 'nullable|image|max:4096',
            'timeline'    => 'nullable|string',
        ]);

        $data = [
            'tahun_id'    => $tahun->id,
            'nama_bidang' => $validated['nama_bidang'],
            'timeline'    => $validated['timeline'] ?? null,
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('bidang-lomba', 'public');
        }

        BidangLomba::create($data);

        return redirect()->route('bidang-lomba.index')->with('success', 'Bidang lomba berhasil ditambahkan.');
    }

    public function edit(BidangLomba $bidangLomba)
    {
        return view('bidang-lomba.edit', compact('bidangLomba'));
    }

    public function update(Request $request, BidangLomba $bidangLomba)
    {
        $validated = $request->validate([
            'nama_bidang' => 'required|string|max:255',
            'image'       => 'nullable|image|max:4096',
            'timeline'    => 'nullable|string',
        ]);

        $data = [
            'nama_bidang' => $validated['nama_bidang'],
            'timeline'    => $validated['timeline'] ?? null,
        ];

        if ($request->hasFile('image')) {
            if ($bidangLomba->image) {
                Storage::disk('public')->delete($bidangLomba->image);
            }
            $data['image'] = $request->file('image')->store('bidang-lomba', 'public');
        }

        $bidangLomba->update($data);

        return redirect()->route('bidang-lomba.index')->with('success', 'Bidang lomba berhasil diperbarui.');
    }

    public function destroy(BidangLomba $bidangLomba)
    {
        if ($bidangLomba->image) {
            Storage::disk('public')->delete($bidangLomba->image);
        }
        $bidangLomba->delete();

        return redirect()->route('bidang-lomba.index')->with('success', 'Bidang lomba berhasil dihapus.');
    }
}
