<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fakultas; // Tambahkan ini agar Model bisa digunakan

class FakultasController extends Controller
{
    // Letakkan function di sini
    
    public function store(Request $request)
    {
        $request->validate([
            'nama_fakultas' => 'required|string|max:255',
            'nama_dekan' => 'required|string|max:255',
        ]);

        $simpan = Fakultas::create($request->all());

        if($simpan) {
            return redirect()->route('fakultas.index')->with('success', 'Data Fakultas berhasil disimpan!');
        } else {
            return back()->with('error', 'Data Fakultas gagal disimpan!');
        }
    }
public function index()
    {
        // Ini akan mencari dan menampilkan file resources/views/fakultas/index.blade.php
        return view('fakultas.index');
    }
    // Kalau nanti ada function lain (seperti index, create, update, destroy),
    // letakkan di bawah function store ini, masih di dalam kurung kurawal class.
}