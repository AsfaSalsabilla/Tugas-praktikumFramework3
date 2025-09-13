<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjam;

class PeminjamController extends Controller
{
    public function index()
    {
        $peminjams = Peminjam::all();
        return view('buku', ['data' => \App\Models\Buku::all(), 'peminjams' => $peminjams]);
    }

    public function create()
    {
        return view('tambah_peminjam');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'umur' => 'required|integer',
            'email' => 'required|email'
        ]);

        Peminjam::create($request->all());

        return redirect('/buku')->with('success', 'Peminjam berhasil ditambahkan!');
    }
}
