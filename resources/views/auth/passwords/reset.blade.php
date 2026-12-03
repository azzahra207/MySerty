@extends('layouts.app')
@section('page-title', 'Reset Password')
@section('breadcrumb', 'Reset Password')

@section('content')
@include('auth.partials.gaya')

<div class="kartu-auth d-flex align-items-center">
    <div class="row w-100 mx-0 align-items-center g-5">
        @include('auth.partials.panel')

        <div class="col-lg-6">
        <div class="form-auth mx-auto">
    <div class="text-center mb-4">
        <span class="text-brand auth-kuas d-inline-block d-lg-none mb-3"><span>My</span>Serti</span>
        <h1 class="auth-judul fw-bold mb-1">Buat password baru</h1>
        <p class="mb-0">Isi email akunmu, lalu tentukan password baru.</p>
    </div>

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="mb-3">
            <label for="email">Email</label>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus placeholder="nama@email.com">
            @error('email')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password">Password baru</label>
            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter">
            @error('password')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password-confirm">Ulangi password baru</label>
            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" placeholder="Ketik ulang password">
        </div>

        <button type="submit" class="btn btn-emas btn-lg fw-bold w-100">Simpan password baru</button>
    </form>
        </div>
        </div>
    </div>
</div>
@endsection
