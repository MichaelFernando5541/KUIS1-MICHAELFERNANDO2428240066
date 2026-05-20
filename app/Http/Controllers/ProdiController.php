<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProdiController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'nama_prodi' => 'required|string|max:255',
        'nama_kaprodi' => 'required|string|max:255',
        'alias_prodi' => 'required|string|max:50',
    ]);

    $simpan = Prodi::create($request->all());

    if($simpan) {
        return redirect()->route('prodi.index')->with('success', 'Data Prodi berhasil disimpan!');
    } else {
        return back()->with('error', 'Data Prodi gagal disimpan!');
    }
}
}
