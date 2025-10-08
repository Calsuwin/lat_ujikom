@extends('layouts.app')

@section('title', 'Esktrakurikuler')
@section('content')
<div class="container" style="margin-top: 200px; margin-bottom: 100px;">
    <h1 class="text-center">Selamat datang di Esktrakurikuler</h1>
    <p class="text-center">Ini adalah halaman esktrakurikuler.</p>

       <h1 class="fw-bold" style="margin-top: 5rem; margin-bottom: 2rem;">Esktrakurikuler Sekolah
<hr style="height: 3px; background-color: #000; margin-top: 10px; margin-bottom: 10px;">
    </h1>
    @foreach ( $eskuls as $eskul )
        <div class="card" style="width: 18rem;">
  <img src="{{ asset('storage/' . $eskul->image) }}" class="card-img-top" alt="{{ $eskul->judul }}">
  <div class="card-body">
    <h5 class="card-title">{{ $eskul->judul }}</h5>
    <p class="card-text">{{ $eskul->deskripsi }}</p>
    <a href="#" class="btn btn-primary">Go somewhere</a>
  </div>
</div>
    @endforeach
</div>
@endsection