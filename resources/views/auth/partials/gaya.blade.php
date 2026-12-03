{{-- Gaya bersama untuk halaman login, register, lupa password, dan reset password --}}
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@800&display=swap" rel="stylesheet">
<style>
    /* Bingkai emas memenuhi area konten (tinggi layar dikurangi topbar 68px dan jarak) */
    .kartu-auth {
        min-height: calc(100vh - 68px - 32px);
        border: 80px solid transparent;
        border-image: url('{{ asset('images/home/bingkai-hero-canva.png') }}') 110 / 80px stretch;
        color: #4b5563;
    }
    .form-auth { max-width: 440px; }
    .auth-kuas {
        background: url('{{ asset('images/home/kuas-navy.png') }}') center / 100% 100% no-repeat;
        padding: 2px 40px;
        font-size: 2.4rem;
    }
    .auth-judul {
        font-family: Arial, Helvetica, sans-serif;
        color: #1e2a3e;
        font-size: 1.75rem;
    }
    .auth-sertifikat {
        width: 100%;
        max-width: 420px;
        transform: rotate(-3deg);
        box-shadow: 0 18px 40px rgba(30, 42, 62, .18);
    }
    .kartu-auth label { color: #1e2a3e; font-weight: 600; margin-bottom: 6px; }
    .kartu-auth .form-control { padding: 10px 14px; border-color: #e5cf86; }
    .kartu-auth .form-control:focus { border-color: #e5bc62; box-shadow: 0 0 0 .2rem rgba(229, 188, 98, .3); }
    .kartu-auth .form-check-input:checked { background-color: #e5bc62; border-color: #e5bc62; }
    .btn-emas { background: #e5bc62; color: #1e2a3e; }
    .btn-emas:hover { background: #d9ab4c; color: #1e2a3e; }
    .link-auth { color: #8a6d1a; text-decoration: none; }
    .link-auth:hover { color: #1e2a3e; text-decoration: underline; }

    @media (max-width: 576px) {
        .kartu-auth { border-width: 32px; border-image-width: 32px; min-height: 0; }
        .auth-kuas { font-size: 2rem; }
    }
</style>
