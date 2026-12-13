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
    .btn-emas { background: #e5bc62; color: #1e2a3e; }
    .btn-emas:hover { background: #d9ab4c; color: #1e2a3e; }

    /* ===== KOTAK RINCIAN ===== */
    .kotak-rincian {
        position: relative;
        background: #fffaf0;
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
</style>

@php
    $rincian = [
        'Desain template'  => 'Dibuat sendiri lewat editor visual (teks, gambar, QR code)',
        'Data peserta'     => 'Import dari CSV dengan template otomatis untuk generate massal',
        'Nomor sertifikat' => 'Berurutan otomatis, format {no}/{kode}/{tahun}',
        'Ekspor oleh admin' => 'Sertifikat dikelola & diekspor oleh admin (bukan halaman publik peserta)',
        'Penyimpanan'      => 'Template dan file sertifikat disimpan di server sendiri',
    ];
    $contohSertifikat = [
        ['nama' => 'Olivia Wilson', 'nomor' => '064/HMIF/2026', 'gambar' => 'sertifikat-emas.png'],
        ['nama' => 'Joseph Adeyemi', 'nomor' => '063/HMIF/2026', 'gambar' => 'sertifikat-biru.png'],
        ['nama' => 'Rina Hapsari', 'nomor' => '062/HMIF/2026', 'gambar' => 'sertifikat-tosca.png'],
    ];
    $faq = [
        'Bagaimana peserta mendapatkan sertifikatnya?'    => 'Admin atau panitia yang mengelola dan mengekspor sertifikat dari panel admin (satuan maupun massal/ZIP), lalu membagikannya kepada peserta.',
        'Apakah desainnya harus dibuat di aplikasi lain?' => 'Tidak harus. Template bisa dibuat langsung di editor visual MySerti.',
        'Di mana file sertifikat disimpan?'               => 'Template dan file sertifikat disimpan di server pribadi, datanya dikelola lewat database.',
        'Bagaimana panitia lain bergabung?'               => 'Bagikan kode organisasi, lalu anggota memasukkannya di menu Join Organisasi.',
    ];
@endphp

{{-- Serti --}}
<div class="hero-home text-center mb-5">
    <div class="py-2 px-lg-4">
        <div class="mb-5">
            <span class="text-brand hero-kuas d-inline-block"><span>My</span>Serti</span>
        </div>
        <h1 class="hero-judul fw-bold text-black mx-auto mb-3" style="max-width:760px">
            Membuat sertifikat secara efisien dan massal
        </h1>
        <p class="fs-5 text-secondary mx-auto mb-5" style="max-width:780px">
            Buat template di editor visual, buat sertifikat otomatis dari data peserta.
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

<div class="mx-auto" style="max-width:1068px; color:#4b5563">

    {{-- Yang dikerjakan --}}
    <h2 class="fs-2 fw-bold mb-4" style="color:#1e2a3e">Yang dikerjakan MySerti untuk panitia</h2>
    <div class="kotak-rincian px-3 px-md-5 py-2 mb-5">
        <img src="{{ asset('images/home/sudut-emas.png') }}" alt="" class="sudut-emas kiri-atas">
        <img src="{{ asset('images/home/sudut-emas.png') }}" alt="" class="sudut-emas kanan-atas">
        <img src="{{ asset('images/home/sudut-emas.png') }}" alt="" class="sudut-emas kiri-bawah">
        <img src="{{ asset('images/home/sudut-emas.png') }}" alt="" class="sudut-emas kanan-bawah">

        @foreach($rincian as $label => $isi)
            <div class="row mx-0 py-4 px-md-4" style="{{ $loop->last ? '' : 'border-bottom:1px solid #e5cf86' }}">
                <div class="col-md-4 px-0 fs-5 fw-bold" style="color:#1e2a3e">{{ $label }}</div>
                <div class="col-md-8 px-0 text-md-end">{{ $isi }}</div>
            </div>
        @endforeach
    </div>

    {{-- Contoh hasil sertifikat (dikelola admin) --}}
    <h2 class="fs-2 fw-bold mb-2" style="color:#1e2a3e">Contoh hasil sertifikat yang dikelola admin</h2>
    <p class="mb-4">Seluruh sertifikat diproses, dicek, dan diekspor langsung oleh admin/panitia (format gambar atau ZIP) sebelum dibagikan ke peserta.</p>
    <div class="card mb-5" style="border:1px solid #e5cf86;">
        <div class="row g-3">
            @foreach($contohSertifikat as $s)
                <div class="col-md-4">
                    <div class="rounded-3 p-3 h-100 d-flex flex-column" style="background:#fffaf0; border:1px solid #e5cf86;">
                        <div class="d-flex gap-3 mb-3 align-items-center">
                            <img src="{{ asset('images/home/' . $s['gambar']) }}" alt="Sertifikat {{ $s['nama'] }}" class="rounded" style="width:42%; border:1px solid #e5cf86;">
                            <div>
                                <div class="fw-bold" style="color:#1e2a3e">{{ $s['nama'] }}</div>
                                <small class="d-block" style="color:#8a6d1a">{{ $s['nomor'] }}</small>
                                <span class="badge rounded-pill mt-2" style="background:#1e2a3e; color:#e5bc62; font-size:0.7rem;">PNG / ZIP</span>
                            </div>
                        </div>
                        <button type="button"
                                class="btn btn-emas fw-bold w-100 mt-auto btn-preview-sertifikat"
                                data-bs-toggle="modal"
                                data-bs-target="#modalPreviewSertifikat"
                                data-nama="{{ $s['nama'] }}"
                                data-nomor="{{ $s['nomor'] }}"
                                data-gambar="{{ asset('images/home/' . $s['gambar']) }}">
                            <i class="bi bi-eye me-1"></i> Preview
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Modal Preview Sertifikat --}}
    <div class="modal fade modal-tema" id="modalPreviewSertifikat" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title mb-0" id="previewNama">Preview Sertifikat</h5>
                        <small id="previewNomor" style="color:#8a6d1a;"></small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body text-center" style="background:#faf7f0;">
                    <img id="previewGambar" src="" alt="Preview Sertifikat" class="img-fluid rounded shadow-sm" style="border:1px solid #e5cf86; max-height:70vh;">
                </div>
                <div class="modal-footer justify-content-between">
                    <small class="text-muted"><i class="bi bi-shield-check me-1" style="color:#8a6d1a;"></i>Contoh hasil — file asli diekspor oleh admin/panitia.</small>
                    <button type="button" class="btn btn-navy btn-sm px-3" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Pertanyan --}}
    <h2 class="fs-2 fw-bold mb-4" style="color:#1e2a3e">Pertanyaan panitia</h2>
    <div class="row g-4 mb-4">
        @foreach($faq as $tanya => $jawab)
            <div class="col-md-6">
                <div class="fs-5 fw-bold mb-1" style="color:#1e2a3e">{{ $tanya }}</div>
                <div>{{ $jawab }}</div>
            </div>
        @endforeach
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('modalPreviewSertifikat');
    if (!modal) return;

    modal.addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        if (!btn) return;

        document.getElementById('previewNama').textContent = btn.getAttribute('data-nama') || 'Preview Sertifikat';
        document.getElementById('previewNomor').textContent = btn.getAttribute('data-nomor') || '';
        const img = document.getElementById('previewGambar');
        img.src = btn.getAttribute('data-gambar') || '';
        img.alt = 'Sertifikat ' + (btn.getAttribute('data-nama') || '');
    });
});
</script>
@endpush
