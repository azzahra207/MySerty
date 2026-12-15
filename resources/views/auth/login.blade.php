@extends('layouts.app')
@section('page-title', 'Masuk')
@section('breadcrumb', 'Masuk')

@section('content')
@include('auth.partials.gaya')

<div class="kartu-auth d-flex align-items-center">
    <div class="row w-100 mx-0 align-items-center g-5">
        @include('auth.partials.panel')

        <div class="col-lg-6">
        <div class="form-auth mx-auto">
    <div class="text-center mb-4">
        <span class="text-brand auth-kuas d-inline-block d-lg-none mb-3"><span>My</span>Serti</span>
        <h1 class="auth-judul fw-bold mb-1">Masuk ke akunmu</h1>
        <p class="mb-0">Kelola template dan sertifikat organisasimu.</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-3">
            <label for="email">Email atau username</label>
            <input id="email" type="text" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="nama@email.com">
        </div>

        <div class="mb-3">
            <label for="password">Password</label>
            <div class="position-relative">
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Password">
                <span class="position-absolute top-50 end-0 translate-middle-y me-3" style="cursor: pointer;" onclick="togglePassword()">
                    <i id="eye-icon" class="bi bi-eye text-secondary fs-5"></i>
                </span>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="form-check mb-0">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label fw-normal" for="remember">Ingat saya</label>
            </div>
            @if (Route::has('password.request'))
                <a class="link-auth" href="{{ route('password.request') }}">Lupa password?</a>
            @endif
        </div>

        <a href="{{route('google.login')}}" class="btn btn-light mb-2 align-items-center d-flex border mb-3" >
            <img style="width:30px;" class="h-auto mr-2" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/3/3c/Google_Favicon_2025.svg/250px-Google_Favicon_2025.svg.png?utm_source=commons.wikimedia.org&utm_campaign=index&utm_content=thumbnail" alt="">
             Login dengan Google</a>

        <button type="submit" class="btn btn-emas btn-lg fw-bold w-100 mb-3">Masuk</button>

        @if (Route::has('register'))
            <p class="text-center mb-0">
                Belum punya akun? <a class="link-auth fw-bold" href="{{ route('register') }}">Daftar</a>
            </p>
        @endif
    </form>
        </div>
        </div>
    </div>
</div>

<script>
    function togglePassword() {
        var passwordInput = document.getElementById("password");
        var eyeIcon = document.getElementById("eye-icon");

        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            eyeIcon.classList.remove("bi-eye");
            eyeIcon.classList.add("bi-eye-slash");
        } else {
            passwordInput.type = "password";
            eyeIcon.classList.remove("bi-eye-slash");
            eyeIcon.classList.add("bi-eye");
        }
    }
</script>
@endsection