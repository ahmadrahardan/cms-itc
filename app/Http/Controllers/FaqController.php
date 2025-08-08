<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Tahun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FaqController extends Controller
{
    public function index()
    {
        $tahun = Tahun::orderBy('order')->first();
        if (!$tahun) {
            return back()->with('error', 'Belum ada data tahun.');
        }

        $faqs = $tahun->faqs; // relasi hasMany
        return view('faq.index', compact('faqs', 'tahun'));
    }

    public function create()
    {
        $tahun = Tahun::orderBy('order')->first();
        return view('faq.create', compact('tahun'));
    }

    public function store(Request $request)
    {
        $tahun = Tahun::orderBy('order')->first();

        $validated = $request->validate([
            'pertanyaan' => 'required|string|max:255',
            'jawaban'    => 'required|string',
            'background' => 'nullable|image|max:4096',
        ]);

        $data = [
            'tahun_id'   => $tahun->id,
            'pertanyaan' => $validated['pertanyaan'],
            'jawaban'    => $validated['jawaban'],
        ];

        if ($request->hasFile('background')) {
            $data['background'] = $request->file('background')->store('faq-background', 'public');
        }

        Faq::create($data);

        return redirect()->route('faq.index')->with('success', 'FAQ berhasil ditambahkan.');
    }

    public function edit(Faq $faq)
    {
        return view('faq.edit', compact('faq'));
    }

    public function update(Request $request, Faq $faq)
    {
        $validated = $request->validate([
            'pertanyaan' => 'required|string|max:255',
            'jawaban'    => 'required|string',
            'background' => 'nullable|image|max:4096',
        ]);

        $data = [
            'pertanyaan' => $validated['pertanyaan'],
            'jawaban'    => $validated['jawaban'],
        ];

        if ($request->hasFile('background')) {
            if ($faq->background) {
                Storage::disk('public')->delete($faq->background);
            }
            $data['background'] = $request->file('background')->store('faq-background', 'public');
        }

        $faq->update($data);

        return redirect()->route('faq.index')->with('success', 'FAQ berhasil diperbarui.');
    }

    public function destroy(Faq $faq)
    {
        if ($faq->background) {
            Storage::disk('public')->delete($faq->background);
        }
        $faq->delete();

        return redirect()->route('faq.index')->with('success', 'FAQ berhasil dihapus.');
    }
}
