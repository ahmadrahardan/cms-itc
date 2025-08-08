<?php

namespace App\Http\Controllers;

use App\Models\Dashboard;
use Illuminate\Http\Request;
use App\Models\Tahun;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tahun = Tahun::orderBy('order')->first();
        if (!$tahun) {
            return redirect()->back()->with('error', 'Belum ada data tahun.');
        }

        $dashboard = Dashboard::firstOrCreate(['tahun_id' => $tahun->id]);

        return view('dashboard.index', compact('dashboard', 'tahun'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {}

    /**
     * Display the specified resource.
     */
    public function show(Dashboard $dashboard)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dashboard $dashboard)
    {
        $tahun = $dashboard->tahun ?? null;
        return view('dashboard.edit', compact('dashboard', 'tahun'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dashboard $dashboard)
    {
        $validated = $request->validate([
            'header' => 'nullable|image|max:4096',
            'remove_header' => 'nullable|boolean',
        ]);

        $data = [];

        if ($request->boolean('remove_header')) {
            if ($dashboard->header) {
                Storage::disk('public')->delete($dashboard->header);
            }
            $data['header'] = null;
        }

        if ($request->hasFile('header')) {
            if ($dashboard->header) {
                Storage::disk('public')->delete($dashboard->header);
            }
            $data['header'] = $request->file('header')->store('headers', 'public');
        }

        if (!empty($data)) {
            $dashboard->update($data);
        }

        return redirect()->route('dashboard.index')->with('success', 'Header berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dashboard $dashboard)
    {
        //
    }
}
