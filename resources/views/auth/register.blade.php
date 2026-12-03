@extends('layouts.app')
@section('page-title', 'Daftar')
@section('breadcrumb', 'Daftar')

@section('content')
@include('auth.partials.gaya')

<div class="kartu-auth d-flex align-items-center">
    <div class="row w-100 mx-0 align-items-center g-5">
        @include('auth.partials.panel')

        <div class="col-lg-6">
        <div class="form-auth mx-auto" style="max-width:520px">
    <div class="text-center mb-4">
        <span class="text-brand auth-kuas d-inline-block d-lg-none mb-3"><span>My</span>Serti</span>
        <h1 class="auth-judul fw-bold mb-1">Buat akun gratis</h1>
        <p class="mb-0">Setelah daftar, buat organisasi atau gabung dengan kode organisasi.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="row g-3 mb-3">
            {{-- Nama --}}
            <div class="col-md-6">
                <label for="name">Nama lengkap</label>
                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="Dewi Lestari">
                @error('name')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            {{-- Username --}}
            <div class="col-md-6">
                <label for="username">Username</label>
                <input id="username" type="text" class="form-control @error('username') is-invalid @enderror" name="username" value="{{ old('username') }}" required autocomplete="username" placeholder="dewi_lestari">
                @error('username')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            {{-- Email --}}
            <div class="col-12">
                <label for="email">Email</label>
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="dewi@email.com">
                @error('email')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            {{-- Password --}}
            <div class="col-md-6">
                <label for="password">Password</label>
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter">
                @error('password')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            {{-- Ulangi password --}}
            <div class="col-md-6">
                <label for="password-confirm">Ulangi password</label>
                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" placeholder="Ketik ulang password">
            </div>
        </div>

        <button type="submit" class="btn btn-emas btn-lg fw-bold w-100 mt-2 mb-3">Daftar</button>

        <p class="text-center mb-0">
            Sudah punya akun? <a class="link-auth fw-bold" href="{{ route('login') }}">Masuk</a>
        </p>
    </form>
        </div>
        </div>
    </div>
</div>
@endsection
