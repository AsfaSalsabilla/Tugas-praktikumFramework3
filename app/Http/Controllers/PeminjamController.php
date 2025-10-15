<?php

namespace App\Http\Controllers; // Lokasi file di folder Controller

use Illuminate\Http\Request;   // Untuk ambil data request (input dari user)
use App\Models\Peminjam;       // Import model Peminjam agar bisa digunakan di controller

class PeminjamController extends Controller
{
    // Method index → menampilkan daftar peminjam + daftar buku
    public function index()
    {
        // Ambil semua data peminjam dari tabel 'peminjam'
        $peminjams = Peminjam::all();

        // Ambil semua data buku dari tabel 'buku' (langsung dipanggil dari model Buku tanpa import di atas)
        // lalu kirim ke view 'buku.blade.php'
        return view('buku', [
            'data' => \App\Models\Buku::all(), // data buku
            'peminjams' => $peminjams         // data peminjam
        ]);
    }

    // Method create → menampilkan form tambah peminjam
    public function create()
    {
        // Arahkan ke view tambah_peminjam.blade.php
        return view('tambah_peminjam');
    }

    // Method store → menyimpan data peminjam baru ke database
    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'nama' => 'required',         // nama wajib diisi
            'umur' => 'required|integer', // umur wajib angka
            'email' => 'required|email'   // email wajib format email
        ]);

        // Simpan data peminjam ke tabel 'peminjam'
        // $request->all() akan memasukkan semua input sesuai field yang ada di model Peminjam
        Peminjam::create($request->all());

        // Setelah data tersimpan, kembali ke halaman /buku dengan pesan sukses
        return redirect('/buku')->with('success', 'Peminjam berhasil ditambahkan!');
    }
    // Tampilkan form edit
    public function edit($id)
    {
        $peminjam = \App\Models\Peminjam::findOrFail($id);
        return view('edit_peminjam', compact('peminjam'));
    }

// Update data
public function update(Request $request, $id)
{
    $peminjam = \App\Models\Peminjam::findOrFail($id);
    $peminjam->update($request->all());

    return redirect('/buku');
}

// Hapus data
public function destroy($id)
{
    $peminjam = \App\Models\Peminjam::findOrFail($id);
    $peminjam->delete();

    return redirect('/buku');
}

}

