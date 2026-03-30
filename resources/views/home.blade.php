@extends('layouts.app')

@section('content')

<section class="hero">
    <div>
        <h1>Temukan Teknologi Terkini untuk Kota Cerdas</h1>
        <p>Marketplace modern untuk smart home & IoT</p>

        <a href="{{ route('proses') }}" class="btn primary">Lihat Produk</a>
        <a href="{{ route('proses') }}" class="btn secondary">Baca Berita</a>
    </div>

    <div>
        <img src="https://via.placeholder.com/400">
    </div>
</section>

<section style="padding:50px;">
    <h2>Berita Terkini</h2>

    <div style="display:flex; gap:20px;">
        <div class="card" onclick="window.location='{{ route('proses') }}'">
            <img src="https://via.placeholder.com/250">
            <p>Transformasi Digital Kota</p>
        </div>

        <div class="card" onclick="window.location='{{ route('proses') }}'">
            <img src="https://via.placeholder.com/250">
            <p>AI & IoT Smart City</p>
        </div>

        <div class="card" onclick="window.location='{{ route('proses') }}'">
            <img src="https://via.placeholder.com/250">
            <p>Teknologi Hijau</p>
        </div>
    </div>
</section>

@endsection
