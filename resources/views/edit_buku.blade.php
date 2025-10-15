@extends('app')

@section('content')
<h1>Edit Buku</h1>
<form action="/buku/{{ $buku->id }}" method="POST">
    @csrf
    @method('PUT')

    <label>Judul</label>
    <input type="text" name="judul" value="{{ $buku->judul }}"><br><br>

    <label>Pengarang</label>
    <input type="text" name="pengarang" value="{{ $buku->pengarang }}"><br><br>

    <label>Penerbit</label>
    <input type="text" name="penerbit" value="{{ $buku->penerbit }}"><br><br>

    <button type="submit">Update</button>
</form>
@endsection
