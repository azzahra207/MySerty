@extends('layouts.app')
@section('page-title', 'Penerima Sertifikat')
@section('breadcrumb', 'Sertifikat / Penerima')

@section('content')
{{-- Tabel: details_certificate (id, id_Sertifikat, NamaPenerima, NomorSertifikat, Elemen) --}}
<div class="card">
    <div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
        <div class="d-flex flex-wrap gap-2">
            <select class="form-select w-auto"><option value="">Semua Organisasi</option><option>AMN</option></select>
            <select class="form-select w-auto"><option value="">Semua Template</option><option>Template Workshop</option></select>
            <input type="text" class="form-control w-auto" placeholder="Cari nama / nomor...">
        </div>
        <button class="btn btn-outline-secondary">Download ZIP (terpilih)</button>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr><th><input type="checkbox"></th><th>No. Sertifikat</th><th>Nama Penerima</th><th>Template</th><th>Organisasi</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                {{-- @foreach($details as $d)
                     $d->id | $d->NomorSertifikat | $d->NamaPenerima | $d->certificate->Judul | $d->certificate->organization->Nama --}}
                <tr>
                    <td><input type="checkbox"></td>
                    <td>001/AMN/2026</td><td>Budi Santoso</td><td>Template Workshop</td><td>AMN</td>
                    <td>
                        <a href="#" class="btn btn-sm btn-info" target="_blank">Preview</a>
                        <a href="#" class="btn btn-sm btn-primary">Download PDF</a>
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit">Edit</button>
                        <form action="#" method="POST" class="d-inline" onsubmit="return confirm('Hapus sertifikat ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                <tr>
                    <td><input type="checkbox"></td>
                    <td>002/AMN/2026</td><td>Siti Aminah</td><td>Template Workshop</td><td>AMN</td>
                    <td>
                        <a href="#" class="btn btn-sm btn-info" target="_blank">Preview</a>
                        <a href="#" class="btn btn-sm btn-primary">Download PDF</a>
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit">Edit</button>
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <form action="#" method="POST" class="modal-content">
            @csrf @method('PUT')
            <div class="modal-header"><h5 class="modal-title">Edit Penerima</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Nama Penerima</label><input type="text" name="NamaPenerima" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Nomor Sertifikat</label><input type="text" name="NomorSertifikat" class="form-control" required></div>
            </div>
            <div class="modal-footer"><button class="btn btn-success">Simpan</button></div>
        </form>
    </div>
</div>
@endsection