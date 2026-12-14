@extends('layouts.app')

@section('body')
<nav class="navbar bg-white border-bottom py-3"><div class="container"><span class="navbar-brand mb-0">Edit Modul Pembelajaran</span><a href="{{ route('admin.modul.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a></div></nav>
<main class="container py-5">
    <div class="row justify-content-center"><div class="col-lg-8">
        <div class="card p-4 p-md-5">
            @if($errors->any())<div class="alert alert-danger"><strong>Periksa kembali isian berikut:</strong><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            <form method="POST" action="{{ route('admin.modul.update',$modulPembelajaran) }}" enctype="multipart/form-data">
                @csrf @method('PUT')
                @include('admin.modul.form')
                <div class="d-flex justify-content-end gap-2 mt-4"><a href="{{ route('admin.modul.index') }}" class="btn btn-light">Batal</a><button class="btn btn-primary">Perbarui Data</button></div>
            </form>
        </div>
    </div></div>
</main>
@endsection
