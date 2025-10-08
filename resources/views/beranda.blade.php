@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="container" style="margin-top: 200px; margin-bottom: 100px;">
    <h1 class="text-center">Selamat datang di Beranda</h1>
    <p class="text-center">Ini adalah halaman beranda.</p>

    <h1 class="fw-bold" style="margin-top: 5rem; margin-bottom: 2rem;">Berita Terkini
<hr style="height: 3px; background-color: #000; margin-top: 10px; margin-bottom: 10px;">
    </h1>
    @foreach ( $beritas as $brt )
        <div class="card" style="width: 18rem;">
  <img src="{{ asset('storage/' . $brt->gambar) }}" class="card-img-top" alt="{{ $brt->judul }}">
  <div class="card-body">
    <h5 class="card-title">{{ $brt->judul }}</h5>
    <p class="card-text">{{ $brt->deskripsi }}</p>
    <a href="#" class="btn btn-primary">Go somewhere</a>
  </div>
</div>
    @endforeach
</div>

@endsection

