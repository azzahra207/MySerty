@extends('layouts.app')
@section('page-title', 'Template Sertifikat')
@section('breadcrumb', 'Sertifikat / Template')

@section('content')
<style>
    .img-bg-template {
        height: 200px;
        object-fit: cover;
        object-position: top;

    }
</style>
<div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
    {{-- Filter organisasi (GET), dibaca controller lewat ?id_Organisasi= --}}
    <form method="GET" action="{{ route('sertifikat.index') }}">
        <select name="id_Organisasi" class="form-select w-auto" onchange="this.form.submit()">
            <option value="">Semua Organisasi</option>
            @foreach($organizations as $o)
                <option value="{{ $o->id }}" {{ request('id_Organisasi') == $o->id ? 'selected' : '' }}>{{ $o->Nama }}</option>
            @endforeach
        </select>
    </form>
    <form action="{{ route('sertifikat.index') }}" method="GET" class="d-flex align-items-center gap-2">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari judul template..." value="{{ $search }}">
        <button type="submit" class="btn btn-sm btn-outline-primary text-nowrap">Cari</button>
        @if($search)
            <a href="{{ route('sertifikat.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset Pencarian">
                Reset
            </a>
        @endif
    </form>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalForm">+ Tambah Template</button>
</div>

<div class="row g-3">
    @forelse($certificates as $c)
    <div class="col-md-4 col-sm-6">
        <div class="card p-2">
            <img src="{{ $c->Background ? asset('storage/' . $c->Background) : 'https://via.placeholder.com/400x280?text=Template' }}"
                 class="img-fluid img-bg-template mb-2" alt="{{ $c->Judul }}">
            <h6>
                {{ $c->Judul }}
                @if($c->is_Premium)
                    <span class="badge bg-warning text-dark">Premium</span>
                @endif
            </h6>
            <small class="text-muted">{{ $c->organization->Nama ?? '-' }} • {{ $c->Orientasi }} • {{ $c->Ukuran }}</small>
            <small class="text-muted">Diubah: {{ $c->updated_at->format('d M Y') }}</small>
            <div class="mt-2 d-flex gap-1 flex-wrap">
                <a href="{{ route('sertifikat.edit', $c->id) }}" class="btn btn-sm btn-success">Buka Editor</a>
                <form action="{{ route('sertifikat.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Hapus template ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12"><div class="card text-center text-muted">Belum ada template.</div></div>
    @endforelse
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalForm" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('sertifikat.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Template Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Judul</label><input type="text" name="Judul" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Organisasi</label>
                    <select name="id_Organisasi" class="form-select" required>
                        @foreach($organizations as $o)
                            <option value="{{ $o->id }}">{{ $o->Nama }}</option>
                        @endforeach
                    </select></div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label">Orientasi</label>
                        <select name="Orientasi" class="form-select">
                            <option value="Landscape">Landscape</option>
                            <option value="Portrait">Portrait</option>
                        </select>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Ukuran</label>
                        <select name="Ukuran" class="form-select">
                            <option>A4</option><option>A5</option>
                            <option>Letter</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3"><label class="form-label">Background (PNG/JPG/WEBP)</label><input type="file" name="Background" class="form-control" accept="image/png,image/jpeg,image/webp"></div>
        <div class="mb-3">
            <label class="form-label d-flex justify-content-between align-items-center">
                <span>Elemen Sertifikat</span>
                <button type="button" class="btn btn-sm btn-outline-success" id="btnTambahElemen">
                    + Tambah Elemen
                </button>
            </label>
        
            <div id="elemenWrapper" class="d-flex flex-column gap-2">
            </div>
            <small class="text-muted">Contoh: Nama Peserta, Judul, Tanggal, QR Code, dll.</small>
        </div>
        <template id="elemenTemplate">
            <div class="row g-2 align-items-center elemen-row border rounded p-2">
                <div class="col-5">
                    <input type="text" name="Elemen[__INDEX__][label]" class="form-control form-control-sm"
                           placeholder="Label (mis. Nama Peserta)" required>
                </div>
                <div class="col-4">
                    <select name="Elemen[__INDEX__][tipe]" class="form-select form-select-sm">
                        <option value="text">Text</option>
                        <option value="image">Image / Logo</option>
                        <option value="qrcode">QR Code</option>
                        <option value="date">Tanggal</option>
                    </select>
                </div>
                
                <div class="col-1 text-end">
                    <button type="button" class="btn btn-sm btn-danger btn-hapus-elemen">&times;</button>
                </div>
                <input type="hidden" name="Elemen[__INDEX__][y]" value="0">
            </div>
        </template>
                {{-- <div class="form-check">
                    <input type="checkbox" name="is_Premium" value="1" class="form-check-input" id="premium"><label for="premium" class="form-check-label">Template Premium</label>
                </div> --}}
            </div>
            <div class="modal-footer"><button class="btn btn-success">Simpan &amp; Buka Editor</button></div>
        </form>
    </div>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const wrapper  = document.getElementById('elemenWrapper');
    const template = document.getElementById('elemenTemplate');
    let index = 0;

    document.getElementById('btnTambahElemen').addEventListener('click', function () {
        const html = template.innerHTML.replaceAll('__INDEX__', index++);
        wrapper.insertAdjacentHTML('beforeend', html);
    });

    wrapper.addEventListener('click', function (e) {
        if (e.target.classList.contains('btn-hapus-elemen')) {
            e.target.closest('.elemen-row').remove();
        }
    });
});
</script>
@endpush
@endsection