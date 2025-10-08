@extends('layouts.app')

@section('title', 'Galeri')

@section('content')
<div class="container" style="margin-top: 200px; margin-bottom: 100px;">
    <h1 class="text-center">Selamat datang di Galeri</h1>
    <p class="text-center">Ini adalah halaman galeri.</p>

       <h1 class="fw-bold text-center" style="margin-top: 5rem; margin-bottom: 2rem;">Galeri Sekolah
<hr style="height: 3px; background-color: #000; margin-top: 10px; margin-bottom: 10px;">
    </h1>
    @foreach ( $galeris as $grl )
        <div class="card" style="width: 18rem;">
  <img src="{{ asset('storage/' . $grl->image) }}" class="card-img-top" alt="{{ $grl->judul }}">
  <div class="card-body">
    <h5 class="card-title">{{ $grl->judul }}</h5>
    <p class="card-text">{{ $grl->deskripsi }}</p>
    <a href="#" class="btn btn-primary">Go somewhere</a>
  </div>
</div>
    @endforeach
</div>
@endsection