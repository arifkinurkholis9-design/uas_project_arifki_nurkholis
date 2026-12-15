@extends('layouts.app')

@section('body')
@php($uploadDisk = Storage::disk(config('filesystems.upload_disk', 'public')))
<nav class="navbar bg-white border-bottom py-3 fixed-top" style="height:68px">
    <div class="container-fluid px-4">
        <span class="navbar-brand mb-0 ms-lg-2">Dashboard</span>
        <div class="d-flex align-items-center">
            <button class="btn btn-light border me-3 d-none d-md-inline">⌕ Search...</button>
            <span class="me-3 text-secondary">{{ auth()->user()->username }}</span>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-danger btn-sm">Logout</button></form>
        </div>
    </div>
</nav>
<div class="container-fluid" style="padding-top:68px">
    <div class="row">
        <aside class="col-lg-2 sidebar p-3 d-none d-lg-block position-fixed" style="top:68px;bottom:0;left:0;width:16.6667%">
            <small class="text-uppercase text-white-50 px-3 d-block mb-2 mt-2">Menu</small>
            <div class="nav flex-column">
                <a class="nav-link active" href="{{ route('admin.modul.index') }}"><span class="me-2">▦</span> Data Modul</a>
                <a class="nav-link" href="{{ route('admin.modul.create') }}"><span class="me-2">＋</span> Tambah Modul</a>
            </div>
        </aside>
        <main class="col-lg-10 offset-lg-2 p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-md-items-center mb-4">
                <div><h3 class="fw-bold mb-1">Data Modul Pembelajaran</h3><small class="text-secondary">Kelola seluruh data modul</small></div>
                <div class="mt-3 mt-md-0 d-flex gap-2">
                    <a href="{{ route('admin.modul.export-pdf') }}" class="btn btn-danger">Export PDF</a>
                    <a href="{{ route('admin.modul.create') }}" class="btn btn-primary">+ Tambah Modul</a>
                </div>
            </div>
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            <div class="card p-3">
                <div class="table-responsive">
                    <table id="modulTable" class="table table-striped align-middle">
                        <thead><tr><th>ID</th><th>Gambar</th><th>Judul Modul</th><th>Mata Kuliah</th><th>Jenjang</th><th>File</th><th>Tahun</th><th>Aksi</th></tr></thead>
                        <tbody>
                        @foreach($moduls as $modul)
                            <tr>
                                <td>{{ $modul->id_modul }}</td>
                                <td>
                                    @if($uploadDisk->exists($modul->gambar))
                                        <img src="{{ $uploadDisk->url($modul->gambar) }}" class="cover" alt="">
                                    @else <span class="text-secondary">-</span>@endif
                                </td>
                                <td>{{ $modul->judul_modul }}</td><td>{{ $modul->mata_kuliah }}</td><td>{{ $modul->jenjang }}</td>
                                <td>@if($uploadDisk->exists($modul->file))<a href="{{ $uploadDisk->url($modul->file) }}" target="_blank" rel="noopener">Lihat file</a>@else - @endif</td>
                                <td>{{ $modul->tahun_terbit }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.modul.show',$modul) }}" class="btn btn-sm btn-info text-white">Detail</a>
                                        <a href="{{ route('admin.modul.edit',$modul) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form method="POST" action="{{ route('admin.modul.destroy',$modul) }}" onsubmit="return confirm('Yakin hapus data ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection

@push('scripts')
<script>new DataTable('#modulTable',{pageLength:10,lengthChange:true,language:{search:"Cari:",lengthMenu:"Tampilkan _MENU_ data",info:"Menampilkan _START_ sampai _END_ dari _TOTAL_ data",zeroRecords:"Data tidak ditemukan",paginate:{previous:"Sebelumnya",next:"Berikutnya"}}});</script>
@endpush
