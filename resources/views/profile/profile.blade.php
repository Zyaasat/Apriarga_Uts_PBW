@extends('layouts.app')

@section('content')

<h2>👤 Profile</h2>

<div class="card p-4">
    <p><b>Nama:</b> {{ auth()->user()->name }}</p>
    <p><b>Email:</b> {{ auth()->user()->email }}</p>
</div>

@endsection