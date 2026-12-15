@extends('layouts.app')

@section('body')
@php($uploadDisk = Storage::disk(config('filesystems.upload_disk', 'public')))
<nav class="navbar bg-white border-bottom py-3"><div class="container"><span class="navbar-brand mb-0">Detail Modul Pembelajaran</span><a href="{{ route('admin.modul.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a></div></nav>
<main class="container py-5">
    <div class="row justify-content-center"><div class="col-lg-8">
        <div class="card overflow-hidden">
            <div class="row g-0">
                <div class="col-md-4 bg-light d-flex align-items-center justify-content-center p-4">
                    @if($uploadDisk->exists($modulPembelajaran->gambar))
                        <img src="{{ $uploadDisk->url($modulPembelajaran->gambar) }}" class="img-fluid rounded" alt="{{ $modulPembelajaran->judul_modul }}">
                    @else <span class="display-1">📘</span>@endif
                </div>
                <div class="col-md-8">
                    <div class="card-body p-4">
                        <h3>{{ $modulPembelajaran->judul_modul }}</h3>
                        <table class="table table-borderless mt-3">
                            <tr><th style="width:180px">ID Modul</th><td>{{ $modulPembelajaran->id_modul }}</td></tr>
                            <tr><th>Mata Kuliah</th><td>{{ $modulPembelajaran->mata_kuliah }}</td></tr>
                            <tr><th>Jenjang</th><td>{{ $modulPembelajaran->jenjang }}</td></tr>
                            <tr><th>Tahun Terbit</th><td>{{ $modulPembelajaran->tahun_terbit }}</td></tr>
                            <tr><th>File Modul</th><td>@if($uploadDisk->exists($modulPembelajaran->file))<a href="{{ $uploadDisk->url($modulPembelajaran->file) }}" target="_blank" rel="noopener">{{ basename($modulPembelajaran->file) }}</a>@else - @endif</td></tr>
                        </table>
                        <a href="{{ route('admin.modul.edit',$modulPembelajaran) }}" class="btn btn-warning">Edit</a>
                    </div>
                </div>
            </div>
        </div>
    </div></div>
</main>
@endsection
