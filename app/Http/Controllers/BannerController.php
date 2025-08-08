<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Tahun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tahun = Tahun::orderBy('order')->first();
        if (!$tahun) {
            return back()->with('error', 'Belum ada data tahun.');
        }

        $banner = Banner::firstOrCreate(['tahun_id' => $tahun->id]);

        return view('banner.index', compact('banner', 'tahun'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

    }

    /**
     * Display the specified resource.
     */
    public function show(Banner $banner)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Banner $banner)
    {
        $tahun = $banner->tahun ?? null;
        return view('banner.edit', compact('banner', 'tahun'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Banner $banner)
    {
        $validated = $request->validate([
            'description'  => 'nullable|string',
            'logo'         => 'nullable|image|max:4096',
            'video'        => 'nullable|file|mimetypes:video/mp4|max:10240', // 10MB
            'remove_logo'  => 'nullable|boolean',
            'remove_video' => 'nullable|boolean',
        ]);

        $data = [];
        if (array_key_exists('description', $validated)) {
            $data['description'] = $validated['description'];
        }

        if ($request->boolean('remove_logo') && $banner->logo) {
            Storage::disk('public')->delete($banner->logo);
            $data['logo'] = null;
        }

        if ($request->boolean('remove_video') && $banner->video) {
            Storage::disk('public')->delete($banner->video);
            $data['video'] = null;
        }

        if ($request->hasFile('logo')) {
            if ($banner->logo) Storage::disk('public')->delete($banner->logo);
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        if ($request->hasFile('video')) {
            if ($banner->video) Storage::disk('public')->delete($banner->video);
            $data['video'] = $request->file('video')->store('videos', 'public');
        }

        if (!empty($data)) {
            $banner->update($data);
        }

        return redirect()->route('banner.index')->with('success', 'Banner berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Banner $banner)
    {
        //
    }
}
