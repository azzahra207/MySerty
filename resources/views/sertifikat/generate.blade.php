@extends('layouts.app')
@section('page-title', 'Generate Sertifikat')
@section('breadcrumb', 'Sertifikat / Generate')

@section('content')
{{--
    Hasil generate disimpan ke tabel details_certificate:
    id_Sertifikat (template) | NamaPenerima | NomorSertifikat | Elemen (JSON)
--}}
<div class="konten-dalam">
<form action="#" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row g-3">
        <!-- Kiri: template & nomor -->
        <div class="col-lg-6">
            <div class="kartu-tema h-100">
                <h5 class="heading-halaman mb-3">1. Template &amp; Nomor</h5>
                <div class="mb-3"><label class="form-label">Template</label>
                    <select name="id_Sertifikat" class="form-select" required>
                        {{-- @foreach($certificates as $c) <option value="{{ $c->id }}">{{ $c->Judul }} ({{ $c->organization->Nama }})</option> --}}
                        <option value="1">Template Workshop (AMN)</option>
                    </select></div>
                <div class="mb-3"><label class="form-label">Format Nomor</label>
                    <input type="text" name="format_nomor" class="form-control" value="{no}/{kode}/{tahun}">
                    <small class="text-muted">{no} = urutan, {kode} = Kode organisasi, {tahun} = tahun berjalan</small></div>
                <div class="mb-3"><label class="form-label">Nomor Awal</label><input type="number" name="nomor_awal" class="form-control" value="1" min="1"></div>
                <div class="mb-3"><label class="form-label">Digit Nomor</label>
                    <select name="digit" class="form-select"><option value="3">3 digit (001)</option><option value="4">4 digit (0001)</option></select></div>
                <div class="alert alert-krem mb-0 py-2 px-3">
                    <strong>Contoh hasil:</strong> <span class="nomor-sertif ms-1">001/AMN/2026</span>
                </div>
            </div>
        </div>

        <!-- Kanan: penerima -->
        <div class="col-lg-6">
            <div class="kartu-tema">
                <h5 class="heading-halaman mb-3">2. Penerima</h5>
                <ul class="nav nav-tabs nav-tabs-tema mb-3">
                    <li class="nav-item"><button type="button" class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabManual">Ketik Manual</button></li>
                    <li class="nav-item"><button type="button" class="nav-link" data-bs-toggle="tab" data-bs-target="#tabCsv">Upload CSV</button></li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="tabManual">
                        <textarea name="nama_penerima" class="form-control" rows="6" placeholder="Satu nama per baris"></textarea>
                    </div>
                    <div class="tab-pane fade" id="tabCsv">
                        <input type="file" name="csv" class="form-control" accept=".csv">
                        <small class="text-muted">Kolom pertama: nama penerima</small>
                    </div>
                </div>
            </div>

            <div class="kartu-tema mt-3">
                <h5 class="heading-halaman mb-3">3. Elemen <span class="fw-normal text-muted small">(opsional)</span></h5>
                <textarea name="Elemen" class="form-control font-monospace" rows="4" placeholder='[{"type":"text","key":"nama","x":400,"y":300,"size":32}]'></textarea>
                <small class="text-muted">JSON posisi/gaya teks, disimpan ke kolom Elemen. Kosongkan jika belum dipakai.</small>
                <div class="mt-3 d-flex gap-2">
                    <button type="button" class="btn btn-outline-emas px-3">Preview</button>
                    <button class="btn btn-emas px-4">Generate Sertifikat</button>
                </div>
            </div>
        </div>
    </div>
</form>
</div>
@endsection