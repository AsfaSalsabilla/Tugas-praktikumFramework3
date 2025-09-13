@extends('app')

@section('content')
<div style="text-align: center; margin-bottom: 20px;">
    <img src="{{ asset('images/foto1.jpg') }}" alt="User Icon" width="300">
</div>

<h1 style="text-align:center">Tambah Peminjam</h1>

<form action="/simpan_peminjam" method="POST" style="text-align:center">
    @csrf
    <div>
    <label>Nama:</label>
    <input type="text" name="nama" required><br><br>
    </div>

    <div>
    <label>Umur:</label>
    <input type="number" name="umur" required><br><br>
    </div>

    <div>
    <label>Email:</label>
    <input type="email" name="email" required><br><br>
    </div>

    <div>
    <button type="submit">Simpan</button>
    </div>
</form>
@endsection
