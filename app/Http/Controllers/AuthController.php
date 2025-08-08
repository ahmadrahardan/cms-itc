<?php

namespace App\Http\Controllers;

use App\Models\Auth;
use App\Models\Tahun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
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

        $authImage = Auth::firstOrCreate(['tahun_id' => $tahun->id]);

        return view('authimage.index', compact('authImage', 'tahun'));
    }

    public function edit(Auth $authImage)
    {
        return view('authimage.edit', compact('authImage'));
    }

    public function update(Request $request, Auth $authImage)
    {
        $validated = $request->validate([
            'login'    => 'nullable|image|max:4096',
            'register' => 'nullable|image|max:4096',
            'remove_login'   => 'nullable|boolean',
            'remove_register'=> 'nullable|boolean',
        ]);

        $data = [];

        if ($request->boolean('remove_login') && $authImage->login_image) {
            Storage::disk('public')->delete($authImage->login_image);
            $data['login_image'] = null;
        }

        if ($request->boolean('remove_register') && $authImage->register_image) {
            Storage::disk('public')->delete($authImage->register_image);
            $data['register_image'] = null;
        }

        if ($request->hasFile('login')) {
            if ($authImage->login_image) Storage::disk('public')->delete($authImage->login_image);
            $data['login'] = $request->file('login')->store('auth_images', 'public');
        }

        if ($request->hasFile('register')) {
            if ($authImage->register_image) Storage::disk('public')->delete($authImage->register_image);
            $data['register'] = $request->file('register')->store('auth_images', 'public');
        }

        if (!empty($data)) {
            $authImage->update($data);
        }

        return redirect()->route('authimage.index')->with('success', 'Gambar autentikasi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Auth $auth)
    {
        //
    }
}
