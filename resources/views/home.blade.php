@extends('layouts.app')
@section('page-title', 'Home')
@section('breadcrumb', '')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@800&display=swap" rel="stylesheet">
<style>
    /* ===== HERO ===== */
    .hero-home {
        border: 100px solid transparent;
        border-image: url('{{ asset('images/home/bingkai-hero-canva.png') }}') 110 / 100px stretch;
    }
    .hero-kuas {
        background: url('{{ asset('images/home/kuas-navy.png') }}') center / 100% 100% no-repeat;
        padding: 4px 56px;
        font-size: clamp(1.8rem, 3.4vw, 3.1rem);
    }
    .hero-judul {
        font-family: Arial, Helvetica, sans-serif;
        font-size: clamp(1.8rem, 3.8vw, 3.4rem);
        text-shadow: 0 4px 14px rgba(0, 0, 0, .35);
    }
    .btn-emas { background: #e5bc62; }
    .btn-emas:hover { background: #d9ab4c; }

    /* ===== KOTAK RINCIAN ===== */
    .kotak-rincian {
        position: relative;
        border: 2px solid #e5cf86;
        border-radius: 12px;
    }
    .sudut-emas { position: absolute; width: clamp(64px, 8vw, 115px); pointer-events: none; }
    .sudut-emas.kanan-atas  { top: -1px; right: -1px; transform: scaleX(-1); }
    .sudut-emas.kiri-atas   { top: -1px; left: -3px; }
    .sudut-emas.kiri-bawah  { bottom: -1px; left: -1px; transform: scaleY(-1); }
    .sudut-emas.kanan-bawah { bottom: -1px; right: -1px; transform: scale(-1); }

    @media (max-width: 576px) {
        .hero-home { border-width: 40px; border-image-width: 40px; }
        .hero-kuas { padding: 4px 32px; }
    }
    header{
            background-color: rgb(16, 16, 145);
            /* background-image:url(aset/nusantara.jpg); */
            background-attachment: fixed;
            height: 200px;
            margin:0;
            padding-top:50px;
        }
    header > h1{
            margin:0;
            font-size: 5vw;
        }
</style>

@php
    $rincian = [
        'Desain template'  => 'Dibuat sendiri lewat editor visual',
        'Data peserta'     => 'Sertifikat dibuat otomatis untuk setiap peserta',
        'Nomor sertifikat' => 'Berurutan otomatis, format {no}/{kode}/{tahun}',
        'Penyimpanan'      => 'Template dan file sertifikat disimpan di server sendiri',
    ];
    $contohSertifikat = [
        ['nama' => 'Olivia Wilson', 'nomor' => '064/HMIF/2026', 'gambar' => 'sertifikat-emas.png'],
        ['nama' => 'Joseph Adeyemi', 'nomor' => '063/HMIF/2026', 'gambar' => 'sertifikat-biru.png'],
        ['nama' => 'Rina Hapsari', 'nomor' => '062/HMIF/2026', 'gambar' => 'sertifikat-tosca.png'],
    ];
    $faq = [
        'Bagaimana peserta mendapatkan sertifikatnya?'    => 'Lewat halaman publik: peserta mencari namanya, melihat preview, lalu mengunduh.',
        'Apakah desainnya harus dibuat di aplikasi lain?' => 'Tidak harus. Template bisa dibuat langsung di editor visual MySerti.',
        'Di mana file sertifikat disimpan?'               => 'Template dan file sertifikat disimpan di server pribadi, datanya dikelola lewat database.',
        'Bagaimana panitia lain bergabung?'               => 'Bagikan kode organisasi, lalu anggota memasukkannya di menu Join Organisasi.',
    ];
@endphp

{{-- Serti --}}
{{-- <header>
        <h1 align="center" class="fw-bold">Welcome to <span class="text-brand"><span>My</span>Serti</span></h1>
    </header> --}}
<div class="hero-home text-center mb-5">
    <div class="py-2 px-lg-4">
        <div class="mb-5">
            <span class="text-brand hero-kuas d-inline-block"><span>My</span>Serti</span>
        </div>
        <h1 class="hero-judul fw-bold mx-auto mb-3" style="max-width:760px">
            Membuat sertifikat secara efisien dan massal
        </h1>
        <p class="fs-5 text-secondary mx-auto mb-5" style="max-width:780px">
            Buat template di editor visual, buat sertifikat otomatis dari data peserta,
            lalu peserta mengunduh sertifikatnya sendiri lewat halaman publik.
        </p>
        <div class="row align-items-center g-3">
            <div class="col-sm-4 order-2 order-sm-1">
                <div class="mx-auto mb-1" style="width:200px; border-bottom:2px solid #1e2a3e"></div>
                <small class="text-secondary">Panitia Acara</small>
            </div>
            <div class="col-sm-4 order-1 order-sm-2">
                <img src="{{ asset('images/home/stempel.png') }}" alt="Stempel" class="d-block mx-auto" style="width:120px">
            </div>
            <div class="col-sm-4 order-3">
                <a href="{{ route('login') }}" class="btn btn-emas btn-lg fw-bold px-4 py-3">Masuk untuk mulai</a>
            </div>
        </div>
    </div>
</div>

<div class="mx-auto" style="max-width:1068px;">

    {{-- Yang dikerjakan --}}
    <h2 class="fs-2 fw-bold mb-4">Yang dikerjakan MySerti untuk panitia</h2>
    <div class="kotak-rincian px-3 px-md-5 py-2 mb-5">
        <img src="{{ asset('images/home/sudut-emas.png') }}" alt="" class="sudut-emas kiri-atas">
        <img src="{{ asset('images/home/sudut-emas.png') }}" alt="" class="sudut-emas kanan-atas">
        <img src="{{ asset('images/home/sudut-emas.png') }}" alt="" class="sudut-emas kiri-bawah">
        <img src="{{ asset('images/home/sudut-emas.png') }}" alt="" class="sudut-emas kanan-bawah">

        @foreach($rincian as $label => $isi)
            <div class="row mx-0 py-4 px-md-4" style="{{ $loop->last ? '' : 'border-bottom:1px solid #e5cf86' }}">
                <div class="col-md-4 px-0 fs-5 fw-bold">{{ $label }}</div>
                <div class="col-md-8 px-0 text-md-end">{{ $isi }}</div>
            </div>
        @endforeach
    </div>

    {{-- Halaman publik --}}
    <h2 class="fs-2 fw-bold mb-2">Halaman publik untuk peserta</h2>
    <p class="mb-4">Peserta tidak perlu menunggu dikirimi file. Cukup cari nama, lihat preview, lalu unduh.</p>
    <div class="card mb-5">
        <input type="text" class="form-control rounded-pill mb-4" placeholder="Cari nama atau nomor sertifikat...">
        <div class="row g-3">
            @foreach($contohSertifikat as $s)
                <div class="col-md-4">
                    <div class="rounded-3 p-3 h-100" style="border:1px solid #e5cf86">
                        <div class="d-flex gap-3 mb-3">
                            <img src="{{ asset('images/home/' . $s['gambar']) }}" alt="Sertifikat {{ $s['nama'] }}" style="width:42%">
                            <div>
                                <div class="fw-bold">{{ $s['nama'] }}</div>
                                <small style="color:#8a6d1a">{{ $s['nomor'] }}</small>
                            </div>
                        </div>
                        <div class="d-flex gap-3">
                            <a href="#" class="btn btn-outline-secondary w-50">Preview</a>
                            <a href="#" class="btn btn-emas fw-bold w-50">Unduh PDF</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Pertanyan --}}
    <h2 class="fs-2 fw-bold mb-4">Pertanyaan panitia</h2>
    <div class="row g-4 mb-4">
        @foreach($faq as $tanya => $jawab)
            <div class="col-md-6">
                <div class="fs-5 fw-bold mb-1">{{ $tanya }}</div>
                <div>{{ $jawab }}</div>
            </div>
        @endforeach
    </div>

</div>
@endsection