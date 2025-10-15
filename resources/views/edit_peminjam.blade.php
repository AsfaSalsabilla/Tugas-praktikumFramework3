@extends('app')

@section('content')
<h1>Edit Peminjam</h1>
<form action="/peminjam/{{ $peminjam->id }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nama</label>
    <input type="text" name="nama" value="{{ $peminjam->nama }}"><br><br>

    <label>Umur</label>
    <input type="text" name="umur" value="{{ $peminjam->umur }}"><br><br>

    <label>Email</label>
    <input type="text" name="email" value="{{ $peminjam->email }}"><br><br>

    <button type="submit">Update</button>
</form>
@endsection
