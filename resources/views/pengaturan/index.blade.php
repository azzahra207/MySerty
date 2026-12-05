@extends('layouts.app')
@section('page-title', 'Pengaturan')
@section('breadcrumb', 'Pengaturan')

@push('styles')
<style>
    .avatar-lg {
        width: 120px; height: 120px; border-radius: 50%;
        object-fit: cover; border: 4px solid #fff;
        box-shadow: 0 2px 10px rgba(0,0,0,.15);
    }
    .avatar-initial {
        width: 120px; height: 120px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 48px; font-weight: 600; color: #fff;
        background: linear-gradient(135deg, #198754, #20c997);
        box-shadow: 0 2px 10px rgba(0,0,0,.15);
    }
    .settings-card .nav-tabs .nav-link { color: #6c757d; }
    .settings-card .nav-tabs .nav-link.active { color: #198754; font-weight: 600; }
</style>
@endpush

@section('content')
@php
    $user = auth()->user();
    $openPasswordTab = $errors->password->any() || session('tab') === 'password';
@endphp

<div class="row g-4">
    {{-- Kartu profil ringkas --}}
    <div class="col-lg-4">
        <div class="card shadow-sm text-center h-100">
            <div class="card-body py-4">
                <div class="d-flex justify-content-center mb-3">
                    @if($user->foto)
                        <img src="{{ asset('storage/' . $user->foto) }}" class="avatar-lg" id="avatarPreview" alt="Foto profil">
                    @else
                        <div class="avatar-initial" id="avatarInitial">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                        <img src="" class="avatar-lg d-none" id="avatarPreview" alt="Foto profil">
                    @endif
                </div>

                <h5 class="mb-0">{{ $user->name }}</h5>
                <p class="text-muted mb-2">{{ $user->email }}</p>

                @if($user->username)
                    <span class="badge bg-light text-dark border">{{ $user->username }}</span>
                @endif
                @if($user->google_id)
                    <span class="badge bg-primary">Terhubung dengan Google</span>
                @endif

                <hr>
                <div class="text-muted small">
                    Bergabung sejak {{ optional($user->created_at)->translatedFormat('d F Y') }}
                </div>

                @if($user->foto)
                    <form action="{{ route('pengaturan.foto.hapus') }}" method="POST" class="mt-3"
                          onsubmit="return confirm('Hapus foto profil?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger btn-sm">Hapus Foto</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    {{-- Form pengaturan --}}
    <div class="col-lg-8">
        <div class="card shadow-sm settings-card">
            <div class="card-body">

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <ul class="nav nav-tabs mb-4">
                    <li class="nav-item">
                        <button class="nav-link {{ $openPasswordTab ? '' : 'active' }}" data-bs-toggle="tab" data-bs-target="#tabProfil" type="button">Profil</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link {{ $openPasswordTab ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tabPassword" type="button">Password</button>
                    </li>
                </ul>

                <div class="tab-content">
                    {{-- TAB PROFIL --}}
                    <div class="tab-pane fade {{ $openPasswordTab ? '' : 'show active' }}" id="tabProfil">
                        <form action="{{ route('pengaturan.profil') }}" method="POST" enctype="multipart/form-data">
                            @csrf @method('PUT')

                            <div class="mb-3">
                                <label class="form-label">Foto Profil</label>
                                <input type="file" name="foto" id="fotoInput" accept="image/png,image/jpeg,image/webp"
                                       class="form-control @error('foto') is-invalid @enderror">
                                <div class="form-text">JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
                                @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama</label>
                                    <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                           class="form-control @error('name') is-invalid @enderror">
                                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" name="username" value="{{ old('username', $user->username) }}"
                                           class="form-control @error('username') is-invalid @enderror">
                                    @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                       class="form-control @error('email') is-invalid @enderror">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <button class="btn btn-success">Simpan Profil</button>
                        </form>
                    </div>

                    {{-- TAB PASSWORD --}}
                    <div class="tab-pane fade {{ $openPasswordTab ? 'show active' : '' }}" id="tabPassword">
                        <form action="{{ route('pengaturan.password') }}" method="POST">
                            @csrf @method('PUT')

                            <div class="mb-3">
                                <label class="form-label">Password Lama</label>
                                <input type="password" name="current_password"
                                       class="form-control @if($errors->password->has('current_password')) is-invalid @endif">
                                @if($errors->password->has('current_password'))
                                    <div class="invalid-feedback">{{ $errors->password->first('current_password') }}</div>
                                @endif
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Password Baru</label>
                                <input type="password" name="password"
                                       class="form-control @if($errors->password->has('password')) is-invalid @endif">
                                <div class="form-text">Minimal 8 karakter.</div>
                                @if($errors->password->has('password'))
                                    <div class="invalid-feedback">{{ $errors->password->first('password') }}</div>
                                @endif
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation" class="form-control">
                            </div>

                            <button class="btn btn-success">Ubah Password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Preview foto sebelum disimpan
    document.getElementById('fotoInput')?.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;
        const img = document.getElementById('avatarPreview');
        const initial = document.getElementById('avatarInitial');
        img.src = URL.createObjectURL(file);
        img.classList.remove('d-none');
        if (initial) initial.classList.add('d-none');
    });
</script>
@endpush