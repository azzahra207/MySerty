@extends('layouts.app')
@section('page-title', 'Pengaturan')
@section('breadcrumb', 'Pengaturan')

@section('content')
{{-- Tabel users: name, email, password --}}
<div class="card">
    <ul class="nav nav-tabs mb-3">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabProfil">Profil</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabPassword">Password</button></li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="tabProfil">
            <form action="#" method="POST" class="col-md-6">
                @csrf @method('PUT')
                <div class="mb-3"><label class="form-label">Nama</label><input type="text" name="name" class="form-control" value="{{ auth()->user()->name }}"></div>
                <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ auth()->user()->email }}"></div>
                <button class="btn btn-success">Simpan Profil</button>
            </form>
        </div>

        <div class="tab-pane fade" id="tabPassword">
            <form action="#" method="POST" class="col-md-6">
                @csrf @method('PUT')
                <div class="mb-3"><label class="form-label">Password Lama</label><input type="password" name="current_password" class="form-control"></div>
                <div class="mb-3"><label class="form-label">Password Baru</label><input type="password" name="password" class="form-control"></div>
                <div class="mb-3"><label class="form-label">Konfirmasi Password</label><input type="password" name="password_confirmation" class="form-control"></div>
                <button class="btn btn-success">Ubah Password</button>
            </form>
        </div>
    </div>
</div>
@endsection