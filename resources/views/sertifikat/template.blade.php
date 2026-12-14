@extends('layouts.app')
@section('page-title', 'Template Sertifikat')
@section('breadcrumb', 'Sertifikat / Template')

@section('content')
<style>
    .img-bg-template {
        height: 200px;
        width: 100%;
        object-fit: cover;
        object-position: top;
        border-radius: 10px;
        border: 1px solid #efe4c6;
    }
    .kartu-template {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .kartu-template:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(30, 42, 62, 0.09);
    }
    .preset-item {
        cursor: pointer;
        border: 2px solid #e5cf86;
        border-radius: 10px;
        overflow: hidden;
        transition: transform 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
        background: #fffaf0;
    }
    .preset-item:hover {
        transform: translateY(-2px);
        border-color: #e5bc62;
    }
    .preset-item.aktif {
        border-color: #1e2a3e;
        box-shadow: 0 0 0 3px rgba(229, 188, 98, 0.6);
    }
    .preset-item img {
        width: 100%;
        height: 70px;
        object-fit: cover;
        display: block;
    }
    [data-bs-theme="dark"] .preset-item {
        background: #1c293f;
        border-color: #324461;
    }
    [data-bs-theme="dark"] .preset-item.aktif {
        border-color: #e5bc62;
    }
</style>
<div class="konten-dalam">
<div class="kartu-tema mb-4">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            {{-- Filter organisasi (GET), dibaca controller lewat ?id_Organisasi= --}}
            <form method="GET" action="{{ route('sertifikat.index') }}">
                <select name="id_Organisasi" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                    <option value="">Semua Organisasi</option>
                    @foreach($organizations as $o)
                        <option value="{{ $o->id }}" {{ request('id_Organisasi') == $o->id ? 'selected' : '' }}>{{ $o->Nama }}</option>
                    @endforeach
                </select>
            </form>
            <form action="{{ route('sertifikat.index') }}" method="GET" class="d-flex align-items-center gap-2">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari judul template..." value="{{ $search }}">
                <button type="submit" class="btn btn-sm btn-navy text-nowrap px-3"><i class="bi bi-search me-1"></i> Cari</button>
                @if($search)
                    <a href="{{ route('sertifikat.index') }}" class="btn btn-sm btn-outline-emas" title="Reset Pencarian">
                        Reset
                    </a>
                @endif
            </form>
        </div>
        <button class="btn btn-emas btn-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalForm">+ Tambah Template</button>
    </div>
</div>

<div class="row g-3">
    @forelse($certificates as $c)
    <div class="col-md-4 col-sm-6">
        <div class="kartu-tema kartu-template p-3 h-100 d-flex flex-column">
            <img src="{{ $c->Background ? asset('storage/' . $c->Background) : 'https://via.placeholder.com/400x280?text=Template' }}"
                 class="img-fluid img-bg-template mb-3" alt="{{ $c->Judul }}">
            <h6 class="fw-bold mb-1 d-flex align-items-center justify-content-between gap-2" style="color:#1e2a3e;">
                <span>{{ $c->Judul }}</span>
                @if($c->is_Premium)
                    <span class="badge badge-emas rounded-pill px-2 py-1">Premium</span>
                @endif
            </h6>
            <small class="d-block" style="color:#8a6d1a;">{{ $c->organization->Nama ?? '-' }} • {{ $c->Orientasi }} • {{ $c->Ukuran }}</small>
            <small class="text-muted d-block mb-3">Diubah: {{ $c->updated_at->format('d M Y') }}</small>
            <div class="mt-auto d-flex gap-2 flex-wrap">
                <a href="{{ route('sertifikat.edit', $c->id) }}" class="btn btn-sm btn-emas flex-grow-1">Buka Editor</a>
                <form action="{{ route('sertifikat.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Hapus template ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="kartu-tema text-center text-muted py-5">
            <i class="bi bi-patch-check fs-1 d-block mb-2" style="color:#e5cf86;"></i>
            Belum ada template.
        </div>
    </div>
    @endforelse
</div>
</div>

<!-- Modal Tambah -->
<div class="modal fade modal-tema" id="modalForm" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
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
                <div class="mb-3">
                    <label class="form-label">Background (PNG/JPG/WEBP)</label>
                    <input type="file" name="Background" id="inputBackground" class="form-control mb-2" accept="image/png,image/jpeg,image/webp">
                    <div class="small fw-semibold mb-2" style="color:#8a6d1a;">Atau pilih template bawaan MySerti:</div>
                    <div class="row g-2" id="presetWrapper">
                        @php
                            $presets = [
                                ['label' => 'Tosca Minimalis', 'file' => 'Blue and Yellow Modern Simple Blank Certificate of Appreciation.png'],
                                ['label' => 'Hitam Emas', 'file' => 'Blue and Yellow Modern Simple Blank Certificate of Appreciation (1).png'],
                                ['label' => 'Biru Modern', 'file' => 'Blue and Yellow Modern Simple Blank Certificate of Appreciation (2).png'],
                            ];
                        @endphp
                        @foreach($presets as $p)
                        <div class="col-4">
                            <button type="button"
                                    class="preset-item w-100 p-0 text-center"
                                    data-url="{{ asset('images/home/' . rawurlencode($p['file'])) }}"
                                    data-name="{{ $p['file'] }}">
                                <img src="{{ asset('images/home/' . rawurlencode($p['file'])) }}" alt="{{ $p['label'] }}">
                                <div class="small py-1 fw-semibold" style="font-size:0.72rem;">{{ $p['label'] }}</div>
                            </button>
                        </div>
                        @endforeach
                    </div>
                    <small id="presetStatus" class="text-muted d-block mt-1"></small>
                </div>
        <div class="mb-3">
            <label class="form-label d-flex justify-content-between align-items-center">
                <span>Elemen Sertifikat</span>
                <button type="button" class="btn btn-sm btn-outline-emas" id="btnTambahElemen">
                    + Tambah Elemen
                </button>
            </label>
        
            <div id="elemenWrapper" class="d-flex flex-column gap-2">
            </div>
            <small class="text-muted">Contoh: Nama Peserta, Judul, Tanggal, QR Code, dll.</small>
        </div>
        <template id="elemenTemplate">
            <div class="row g-2 align-items-center elemen-row rounded p-2" style="background:#fffaf0; border:1px solid #e5cf86;">
                <div class="col-5">
                    <input type="text" name="Elemen[__INDEX__][label]" class="form-control form-control-sm"
                           placeholder="Label (mis. Nama Peserta)" required>
                </div>
                <div class="col-5">
                    <select name="Elemen[__INDEX__][tipe]" class="form-select form-select-sm">
                        <option value="text">Text</option>
                        <option value="image">Image / Logo</option>
                        <option value="qrcode">QR Code</option>
                        <option value="date">Tanggal</option>
                    </select>
                </div>
                
                <div class="col-2 text-end">
                    <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-elemen">&times;</button>
                </div>
                <input type="hidden" name="Elemen[__INDEX__][y]" value="0">
            </div>
        </template>
                {{-- <div class="form-check">
                    <input type="checkbox" name="is_Premium" value="1" class="form-check-input" id="premium"><label for="premium" class="form-check-label">Template Premium</label>
                </div> --}}
            </div>
            <div class="modal-footer"><button class="btn btn-emas px-4">Simpan &amp; Buka Editor</button></div>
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

    // Preset background bawaan -> masukkan ke input file via DataTransfer (tanpa ubah backend)
    const inputBg = document.getElementById('inputBackground');
    const presetStatus = document.getElementById('presetStatus');
    const presetBtns = document.querySelectorAll('#presetWrapper .preset-item');

    presetBtns.forEach(function (btn) {
        btn.addEventListener('click', async function () {
            const url = this.dataset.url;
            const fileName = this.dataset.name;
            presetBtns.forEach(b => b.classList.remove('aktif'));
            this.classList.add('aktif');
            if (presetStatus) presetStatus.textContent = 'Memuat template ' + fileName + '...';

            try {
                const res = await fetch(url);
                const blob = await res.blob();
                const file = new File([blob], fileName, { type: blob.type || 'image/png' });
                const dt = new DataTransfer();
                dt.items.add(file);
                inputBg.files = dt.files;
                if (presetStatus) presetStatus.textContent = 'Template dipilih: ' + this.innerText.trim();
            } catch (err) {
                if (presetStatus) presetStatus.textContent = 'Gagal memuat template bawaan. Silakan upload manual.';
            }
        });
    });

    inputBg?.addEventListener('change', function () {
        presetBtns.forEach(b => b.classList.remove('aktif'));
        if (presetStatus) presetStatus.textContent = '';
    });
});
</script>
@endpush
@endsection