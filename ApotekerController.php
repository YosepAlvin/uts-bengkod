<?php

namespace App\Http\Controllers;

use App\Models\Apoteker;
use Illuminate\Http\Request;

class ApotekerController extends Controller
{
    public function index()
    {
        $apotekers = Apoteker::all();
        return view('apoteker.index', compact('apotekers'));
    }

    public function create()
    {
        return view('apoteker.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'alamat' => 'nullable',
            'no_hp' => 'nullable',
        ]);

        Apoteker::create($request->all());

        return redirect()->route('apoteker.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(Apoteker $apoteker)
    {
        return view('apoteker.edit', compact('apoteker'));
    }

    public function update(Request $request, Apoteker $apoteker)
    {
        $request->validate([
            'nama' => 'required',
            'alamat' => 'nullable',
            'no_hp' => 'nullable',
        ]);

        $apoteker->update($request->all());

        return redirect()->route('apoteker.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy(Apoteker $apoteker)
    {
        $apoteker->delete();
        return redirect()->route('apoteker.index')->with('success', 'Data berhasil dihapus');
    }
}
