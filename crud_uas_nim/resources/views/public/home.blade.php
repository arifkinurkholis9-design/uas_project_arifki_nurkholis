@extends('layouts.app')

@section('body')
@php($uploadDisk = Storage::disk(config('filesystems.upload_disk', 'public')))
<nav class="navbar navbar-light bg-white border-bottom py-2">
    <div class="container flex-nowrap px-3">
        <a class="navbar-brand d-flex align-items-center me-2 mb-0" href="/">
            <span class="rounded-circle border border-primary overflow-hidden me-2 flex-shrink-0 bg-white" style="width:38px;height:38px"><img src="{{ asset('logo-unpam.png') }}" alt="Logo Universitas Pamulang" style="width:100%;height:100%;object-fit:contain"></span>
            <span class="lh-1">
                <small class="d-block text-primary" style="font-size:.58rem">UNIVERSITAS PAMULANG</small>
                <strong style="font-size:.82rem">MODUL PEMBELAJARAN</strong>
            </span>
        </a>
        <div class="d-flex align-items-center ms-auto" id="nav">
            <ul class="navbar-nav flex-row align-items-center gap-1 gap-md-3 public-nav">
                <li class="nav-item"><a class="nav-link py-1" href="#modul">Modul</a></li>
                <li class="nav-item"><a class="nav-link py-1" href="#profil">Profil</a></li>
                <li class="nav-item"><a class="nav-link py-1" href="#tentang">Tentang</a></li>
                <li class="nav-item ms-md-2"><a class="btn btn-primary px-3 py-1" href="{{ route('login') }}">Login</a></li>
            </ul>
        </div>
    </div>
</nav>

<header id="profil" class="position-relative overflow-hidden" style="background:linear-gradient(135deg,#edf4ff,#dbe3ff);min-height:110px">
    <div class="position-absolute w-100" style="bottom:-52px;height:82px;background:white;clip-path:polygon(0 18%,100% 95%,100% 100%,0 100%)"></div>
</header>

<section class="bg-white">
    <div class="container py-3">
        <div class="row align-items-center g-3">
            <div class="col-auto text-center">
                <div class="rounded-circle overflow-hidden shadow-sm border border-4 border-white" style="width:112px;height:112px;margin-top:-58px"><img src="{{ asset('arifki-profile.jpeg') }}" alt="Arifki Nurkholis" style="width:100%;height:100%;object-fit:cover"></div>
            </div>
            <div class="col">
                <h1 class="h4 fw-bold mb-1">Arifki Nurkholis</h1>
                <p class="text-primary mb-2 small">Web Development &amp; Rekayasa Web</p>
                <a href="#modul" class="btn btn-primary btn-sm px-3" style="font-size:.72rem">Lihat Modul</a>
            </div>
        </div>
    </div>
</section>

<main class="container py-5" id="modul">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div><span class="text-primary fw-bold">KOLEKSI</span><h2 class="fw-bold mt-1">Modul Terbaru</h2></div>
    </div>
    @if($moduls->isEmpty())
        <div class="alert alert-info">Belum ada modul pembelajaran.</div>
    @else
        <div class="row g-4">
            @foreach($moduls as $modul)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    @if(Str::startsWith($modul->gambar, 'http'))
                        <img src="{{ $modul->gambar }}" class="card-img-top" style="height:180px;object-fit:cover" alt="{{ $modul->judul_modul }}">
                    @elseif($uploadDisk->exists($modul->gambar))
                        <img src="{{ $uploadDisk->url($modul->gambar) }}" class="card-img-top" style="height:180px;object-fit:cover" alt="{{ $modul->judul_modul }}">
                    @else
                        <div class="d-flex align-items-center justify-content-center bg-light" style="height:180px"><span class="display-4">📘</span></div>
                    @endif
                    <div class="card-body">
                        <span class="badge text-bg-light border mb-2">{{ $modul->jenjang }}</span>
                        <h5 class="card-title">{{ $modul->judul_modul }}</h5>
                        <p class="text-secondary mb-2">{{ $modul->mata_kuliah }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-secondary">Terbit {{ $modul->tahun_terbit }}</small>
                            @if($uploadDisk->exists($modul->file))
                                <a href="{{ $uploadDisk->url($modul->file) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">Unduh</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</main>

<footer id="tentang" class="bg-dark text-white py-4 mt-5">
    <div class="container d-flex flex-column flex-md-row justify-content-between">
        <span>© {{ date('Y') }} Modul Pembelajaran</span>
        <span>NIM 251011701011</span>
    </div>
</footer>
@endsection
