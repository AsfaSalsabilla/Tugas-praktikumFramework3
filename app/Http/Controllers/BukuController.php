<?php

namespace App\Http\Controllers;

//import
use App\Models\buku;
use App\Models\Peminjam;
use Illuminate\Http\Request; //import untuk menangani data dr form

class BukuController extends Controller
{
  //menampilkan semua data buku dan peminjam
    public function index(){
        //Ambil semua data dari tabel 
        $data = Buku ::all();
        $peminjams = Peminjam::all(); 
        return view('buku', compact('data', 'peminjams'));  // compact('data', 'peminjams') artinya membuat array
    }

    public function create(){ //untuk menampilkan form tambah buku
        return view('tambah_buku');
    }
    
    public function store(Request $request){ //menyimpan data buku baru ke database
        $validasi = $request->validate([
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
        ]);

     // Simpan data baru ke tabel 'buku'
        Buku::create($validasi);
    // Setelah data tersimpan, redirect ke halaman /buku
        return redirect('/buku');
    }
    // Tampilkan form edit
    public function edit($id)
    {
        $buku = \App\Models\Buku::findOrFail($id);
        return view('edit_buku', compact('buku'));
    }

// Update data
public function update(Request $request, $id)
{
    $buku = \App\Models\Buku::findOrFail($id);
    $buku->update($request->all());

    return redirect('/buku');
}

// Hapus data
public function destroy($id)
{
    $buku = \App\Models\Buku::findOrFail($id);
    $buku->delete();

    return redirect('/buku');
}

}