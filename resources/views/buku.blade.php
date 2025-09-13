@extends('app')
 
@section('content')
<h1>Welcome to our Buku Page</h1>
<div>
    <a href="/tambah_buku"><button>Tambah Buku</button></a>
</div>
<table border="1">
    <thead>
        <tr>
            <th>Judul</th>
            <th>Pengarang</th>
            <th>Penerbit</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $buku)
        <tr>
            <td>{{$buku->judul}}</td>
            <td>{{$buku->pengarang}}</td>
            <td>{{$buku->penerbit}} </td>
        </tr>
        @endforeach
    </tbody>
</table>
<hr>


<h1>Daftar Peminjam</h1>
<div>
    <a href="/peminjam"><button>Tambah Peminjam</button></a>
</div>
<table border="1">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Umur</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>
        @foreach($peminjams as $peminjam)
        <tr>
            <td>{{ $peminjam->nama }}</td>
            <td>{{ $peminjam->umur }}</td>
            <td>{{ $peminjam->email }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection