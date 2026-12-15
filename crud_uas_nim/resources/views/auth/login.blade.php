@extends('layouts.app')

@section('body')
<div class="min-vh-100 d-flex align-items-end align-items-md-center py-5" style="
    background:
        linear-gradient(rgba(235,243,255,.72),rgba(235,243,255,.72)),
        url('{{ asset('kampus-login.jfif') }}') center 75% / cover no-repeat;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-10 col-md-7 col-lg-4">
                <div class="card p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="rounded-circle overflow-hidden d-inline-flex align-items-center justify-content-center mb-3 border border-3 border-white shadow-sm" style="width:64px;height:64px">
                            <img src="{{ asset('logo-unpam.png') }}" alt="Logo Universitas Pamulang" style="width:100%;height:100%;object-fit:contain;background:#fff">
                        </div>
                        <h4 class="fw-bold">Login Admin</h4>
                        <p class="text-secondary small">Masukkan username dan password</p>
                    </div>
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger">{{ $errors->first() }}</div>
                    @endif
                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" value="{{ old('username') }}" class="form-control form-control-lg" required autofocus>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control form-control-lg" required>
                        </div>
                        <button class="btn btn-primary btn-lg w-100">Masuk</button>
                    </form>
                    <a href="/" class="btn btn-link w-100 mt-3 text-decoration-none">← Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
