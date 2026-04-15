@extends('layouts.app')

@section('content')
<div class="container">

    <h4>Tambah Kategori</h4>

    <form method="POST" action="/kategori">
        @csrf
        <div class="mb-3">
            <input type="text" name="nama" class="form-control" placeholder="Nama kategori">
        </div>
        <button class="btn btn-primary">Tambah</button>
    </form>

    <hr>

    <ul>
        @foreach($kategori as $k)
            <li>{{ $k->nama }}</li>
        @endforeach
    </ul>

</div>
@endsection