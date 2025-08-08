<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use App\Models\Tahun;

class ContactController extends Controller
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

        // pastikan selalu ada 1 contact untuk tahun aktif
        $contact = Contact::firstOrCreate(
            ['tahun_id' => $tahun->id],
            [ // nilai default
                'person_1' => null,
                'phone_number_1' => null,
                'person_2' => null,
                'phone_number_2' => null,
            ]
        );

        return view('contact.index', compact('contact', 'tahun'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('contact.create');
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
    public function show(Contact $contact)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Contact $contact)
    {
        // optional: kirim juga tahun agar bisa ditampilkan di form
        $tahun = $contact->tahun ?? null;
        return view('contact.edit', compact('contact', 'tahun'));
    }

    public function update(Request $request, Contact $contact)
    {
        $validated = $request->validate([
            'person_1'       => 'nullable|string|max:100',
            'phone_number_1' => 'nullable|string|max:30',
            'person_2'       => 'nullable|string|max:100',
            'phone_number_2' => 'nullable|string|max:30',
            'clear_all'      => 'nullable|boolean',
        ]);

        $data = [];

        // jika clear_all dicentang, kosongkan semua field CP
        if ($request->boolean('clear_all')) {
            $data = [
                'person_1'       => null,
                'phone_number_1' => null,
                'person_2'       => null,
                'phone_number_2' => null,
            ];
        } else {

            foreach (['person_1','phone_number_1','person_2','phone_number_2'] as $f) {
                if (array_key_exists($f, $validated)) {
                    $data[$f] = $validated[$f];
                }
            }
        }

        if (!empty($data)) {
            $contact->update($data);
        }

        return redirect()->route('contact.index')->with('success', 'Contact berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contact $contact)
    {
        //
    }
}
