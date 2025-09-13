<?php

namespace App\Http\Controllers;
use App\Models\buku;
use App\Models\Peminjam;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(){
        $data = Buku ::all();
        $peminjams = Peminjam::all(); 
        return view('buku', compact('data', 'peminjams'));
    }
    public function create(){
        return view('tambah_buku');
    }
    
    public function store(Request $request){
        $validasi = $request->validate([
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
        ]);

    Buku::create($validasi);
    return redirect('/buku');
    }
}