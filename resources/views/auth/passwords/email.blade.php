@extends('layouts.app')
@section('page-title', 'Lupa Password')
@section('breadcrumb', 'Lupa Password')

@section('content')
@include('auth.partials.gaya')

<div class="kartu-auth d-flex align-items-center">
    <div class="row w-100 mx-0 align-items-center g-5">
        @include('auth.partials.panel')

        <div class="col-lg-6">
        <div class="form-auth mx-auto">
    <div class="text-center mb-4">
        <span class="text-brand auth-kuas d-inline-block d-lg-none mb-3"><span>My</span>Serti</span>
        <h1 class="auth-judul fw-bold mb-1">Lupa password?</h1>
        <p class="mb-0">Masukkan email akunmu. Kami kirim tautan untuk membuat password baru.</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success" role="alert">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-4">
            <label for="email">Email</label>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="nama@email.com">
            @error('email')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        </div>

        <button type="submit" class="btn btn-emas btn-lg fw-bold w-100 mb-3">Kirim tautan reset</button>

        <p class="text-center mb-0">
            Sudah ingat? <a class="link-auth fw-bold" href="{{ route('login') }}">Kembali masuk</a>
        </p>
    </form>
        </div>
        </div>
    </div>
</div>
@endsection
