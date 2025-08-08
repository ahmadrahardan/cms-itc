<?php

namespace App\Http\Controllers;

use App\Models\Sponsor;
use App\Models\Tahun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SponsorController extends Controller
{
    public function index()
    {
        $tahun = Tahun::orderBy('order')->first();
        if (!$tahun) return back()->with('error', 'Belum ada data tahun.');

        $sponsors = $tahun->sponsors()->orderBy('order')->get();
        return view('sponsor.index', compact('sponsors', 'tahun'));
    }

    public function create()
    {
        $tahun = Tahun::orderBy('order')->first();
        return view('sponsor.create', compact('tahun'));
    }

    public function store(Request $request)
    {
        $tahun = Tahun::orderBy('order')->first();
        if (!$tahun) return back()->with('error', 'Belum ada data tahun.');

        $validated = $request->validate([
            'name'   => 'required|string|max:150',
            'image'  => 'required|image|max:4096',
            'url'    => 'nullable|url|max:255',
            'order'  => 'nullable|integer|min:0',
        ]);

        $data = [
            'tahun_id' => $tahun->id,
            'name'     => $validated['name'],
            'url'      => $validated['url'] ?? null,
            'order'    => $validated['order'] ?? 0,
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('sponsors', 'public');
        }

        Sponsor::create($data);

        return redirect()->route('sponsor.index')->with('success', 'Sponsor berhasil ditambahkan.');
    }

    public function edit(Sponsor $sponsor)
    {
        return view('sponsor.edit', compact('sponsor'));
    }

    public function update(Request $request, Sponsor $sponsor)
    {
        $validated = $request->validate([
            'name'   => 'required|string|max:150',
            'image'  => 'nullable|image|max:4096',
            'url'    => 'nullable|url|max:255',
            'order'  => 'nullable|integer|min:0',
            'remove_image' => 'nullable|boolean',
        ]);

        $data = [
            'name'  => $validated['name'],
            'url'   => $validated['url'] ?? null,
            'order' => $validated['order'] ?? ($sponsor->order ?? 0),
        ];

        if ($request->boolean('remove_image') && $sponsor->image) {
            Storage::disk('public')->delete($sponsor->image);
            $data['image'] = null;
        }

        if ($request->hasFile('image')) {
            if ($sponsor->image) Storage::disk('public')->delete($sponsor->image);
            $data['image'] = $request->file('image')->store('sponsors', 'public');
        }

        $sponsor->update($data);

        return redirect()->route('sponsor.index')->with('success', 'Sponsor berhasil diperbarui.');
    }

    public function destroy(Sponsor $sponsor)
    {
        if ($sponsor->image) {
            Storage::disk('public')->delete($sponsor->image);
        }
        $sponsor->delete();

        return redirect()->route('sponsor.index')->with('success', 'Sponsor berhasil dihapus.');
    }
}
