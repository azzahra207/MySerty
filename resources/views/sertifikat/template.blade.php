@extends('layouts.app')
@section('page-title', 'Template Sertifikat')
@section('breadcrumb', 'Sertifikat / Template')

@section('content')
<section class="p-3">

    <style>
        /* ===== Toolbar ===== */
        .tpl-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 1.75rem;
        }
        .tpl-toolbar form {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem;
        }
        .tpl-toolbar .form-control,
        .tpl-toolbar .form-select {
            border-radius: 12px;
            border: 1.5px solid var(--sidebar-border);
            padding: 0.55rem 1rem;
            font-size: 0.88rem;
            background: var(--sidebar-bg);
            color: inherit;
            transition: border-color 0.2s, box-shadow 0.2s, transform 0.2s;
            width: auto;
        }
        .tpl-toolbar .form-control:focus,
        .tpl-toolbar .form-select:focus {
            border-color: var(--sidebar-text-active);
            box-shadow: 0 0 0 4px rgba(29, 70, 206, 0.08);
            transform: translateY(-1px);
        }
        .tpl-toolbar .form-control { min-width: 210px; }
        .tpl-toolbar .form-select  { min-width: 175px; }
        .tpl-toolbar .btn {
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 0.5rem 1.2rem;
            white-space: nowrap;
            letter-spacing: 0.01em;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .tpl-toolbar .btn:hover {
            transform: translateY(-1px);
        }

        /* ===== Grid & Cards ===== */
        .tpl-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 1.5rem;
        }

        .tpl-card {
            position: relative;
            border: 1px solid var(--sidebar-border);
            border-radius: 20px;
            background: var(--sidebar-bg);
            overflow: hidden;
            transition: transform 0.35s cubic-bezier(0.2, 0.8, 0.3, 1),
                        box-shadow 0.35s cubic-bezier(0.2, 0.8, 0.3, 1),
                        border-color 0.3s;
            display: flex;
            flex-direction: column;
            will-change: transform;
        }
        .tpl-card::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 20px;
            padding: 1px;
            background: linear-gradient(135deg,
                        rgba(29, 70, 206, 0.0) 0%,
                        rgba(29, 70, 206, 0.0) 60%,
                        rgba(29, 70, 206, 0.25) 100%);
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            opacity: 0;
            transition: opacity 0.35s;
            pointer-events: none;
        }
        .tpl-card:hover {
            transform: translateY(-6px) scale(1.025);
            box-shadow: 0 24px 48px -16px rgba(29, 70, 206, 0.25),
                        0 8px 16px -8px rgba(0, 0, 0, 0.08);
            border-color: transparent;
        }
        .tpl-card:hover::before {
            opacity: 1;
        }

        .tpl-thumb {
            position: relative;
            height: 185px;
            overflow: hidden;
            background: linear-gradient(135deg, var(--sidebar-active-bg), var(--sidebar-hover-bg));
            border-bottom: 1px solid var(--sidebar-border);
            flex-shrink: 0;
        }
        .tpl-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top;
            display: block;
            transition: transform 0.6s cubic-bezier(0.2, 0.8, 0.3, 1);
        }
        .tpl-card:hover .tpl-thumb img {
            transform: scale(1.08);
        }
        .tpl-thumb::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.10), transparent 45%);
            pointer-events: none;
        }

        /* Premium ribbon */
        .tpl-ribbon {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 3;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            padding: 0.32rem 0.72rem;
            border-radius: 30px;
            background: linear-gradient(135deg, #e8b03a, var(--emas-tua));
            color: #fff;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            box-shadow: 0 4px 12px -2px rgba(202, 139, 22, 0.55);
            animation: ribbonPulse 2.8s ease-in-out infinite;
        }
        @keyframes ribbonPulse {
            0%, 100% { box-shadow: 0 4px 12px -2px rgba(202, 139, 22, 0.55); }
            50%      { box-shadow: 0 4px 18px 0px rgba(202, 139, 22, 0.85); }
        }

        .tpl-body {
            padding: 1.1rem 1.2rem 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
            flex-grow: 1;
        }
        .tpl-title {
            font-weight: 700;
            font-size: 1.02rem;
            color: var(--sidebar-text-active);
            margin: 0 0 0.15rem;
            line-height: 1.35;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .tpl-meta {
            font-size: 0.8rem;
            color: var(--sidebar-text);
            display: flex;
            align-items: center;
            gap: 0.4rem;
            flex-wrap: wrap;
            line-height: 1.4;
        }
        .tpl-meta i {
            opacity: 0.65;
            font-size: 0.85rem;
        }
        .tpl-meta .dot {
            opacity: 0.35;
            font-weight: 700;
        }

        .tpl-actions {
            margin-top: auto;
            padding-top: 0.9rem;
            display: flex;
            gap: 0.45rem;
            flex-wrap: wrap;
        }
        .tpl-actions .btn {
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.78rem;
            padding: 0.4rem 0.9rem;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .tpl-actions .btn:hover {
            transform: translateY(-1px);
        }
        .tpl-actions .btn-success {
            box-shadow: 0 4px 12px -4px rgba(30, 158, 94, 0.5);
        }
        .tpl-actions .btn-danger {
            box-shadow: 0 4px 12px -4px rgba(220, 53, 69, 0.4);
        }

        /* ===== Empty state ===== */
        .empty-state-card {
            grid-column: 1 / -1;
            text-align: center;
            padding: 4rem 1.5rem;
            border: 1.5px dashed var(--sidebar-border);
            border-radius: 20px;
            background: linear-gradient(135deg, var(--sidebar-hover-bg), transparent);
            color: var(--sidebar-text);
            transition: border-color 0.3s, background 0.3s;
        }
        .empty-state-card:hover {
            border-color: var(--sidebar-text-active);
            background: linear-gradient(135deg, var(--sidebar-active-bg), transparent);
        }
        .empty-state-card i {
            font-size: 3rem;
            display: block;
            margin-bottom: 1rem;
            opacity: 0.35;
        }
        .empty-state-card p {
            margin: 0;
            font-size: 0.95rem;
            font-weight: 500;
        }
        .empty-state-card small {
            display: block;
            margin-top: 0.35rem;
            opacity: 0.7;
        }

        /* ===== Modal ===== */
        .modal-content {
            border-radius: 22px;
            border: 1px solid var(--sidebar-border);
            background: var(--sidebar-bg);
            overflow: hidden;
        }
        .modal-header {
            border-bottom: 1px solid var(--sidebar-border);
            padding: 1.3rem 1.6rem 0.9rem;
            background: linear-gradient(135deg, var(--sidebar-active-bg), transparent);
        }
        .modal-body   { padding: 1.6rem; }
        .modal-footer {
            border-top: 1px solid var(--sidebar-border);
            padding: 1rem 1.6rem;
        }
        .modal-footer .btn {
            border-radius: 12px;
            font-weight: 600;
            padding: 0.55rem 1.6rem;
        }

        .form-control, .form-select {
            border-radius: 12px;
            border: 1.5px solid var(--sidebar-border);
            padding: 0.6rem 1rem;
            font-size: 0.92rem;
            transition: border-color 0.2s, box-shadow 0.2s;
            background: var(--sidebar-bg);
            color: inherit;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--sidebar-text-active);
            box-shadow: 0 0 0 4px rgba(29, 70, 206, 0.08);
        }
        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--sidebar-text);
            margin-bottom: 0.4rem;
        }

        .elemen-row {
            background: var(--sidebar-hover-bg);
            border: 1px solid var(--sidebar-border) !important;
            border-radius: 12px !important;
            transition: background 0.2s, transform 0.2s;
            animation: elemenIn 0.25s ease-out;
        }
        .elemen-row:hover {
            background: var(--sidebar-active-bg);
        }
        @keyframes elemenIn {
            from { opacity: 0; transform: translateY(-6px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ===== Buttons ===== */
        .btn-primary {
            background: var(--sidebar-text-active);
            border-color: var(--sidebar-text-active);
            border-radius: 12px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background: #163a9e;
            border-color: #163a9e;
        }
        .btn-success {
            background: #1e9e5e;
            border-color: #1e9e5e;
            border-radius: 12px;
            font-weight: 600;
        }
        .btn-success:hover {
            background: #178a51;
            border-color: #178a51;
        }
        .btn-danger {
            border-radius: 12px;
            font-weight: 600;
        }
        .btn-outline-primary {
            border-radius: 12px;
            border-color: var(--sidebar-text-active);
            color: var(--sidebar-text-active);
            font-weight: 600;
        }
        .btn-outline-primary:hover {
            background: var(--sidebar-active-bg);
            border-color: var(--sidebar-text-active);
            color: var(--sidebar-text-active);
        }
        .btn-outline-secondary {
            border-radius: 12px;
            border-color: var(--sidebar-border);
            color: var(--sidebar-text);
            font-weight: 600;
        }
        .btn-outline-secondary:hover {
            background: var(--sidebar-hover-bg);
            border-color: var(--sidebar-border);
            color: var(--sidebar-text-active);
        }
        .btn-outline-success {
            border-radius: 12px;
            border-color: #1e9e5e;
            color: #1e9e5e;
            font-weight: 600;
            font-size: 0.8rem;
            padding: 0.35rem 0.85rem;
        }
        .btn-outline-success:hover {
            background: #1e9e5e;
            color: #fff;
            border-color: #1e9e5e;
        }

        /* ===== Responsive ===== */
        @media (max-width: 768px) {
            .tpl-grid {
                grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
                gap: 1.1rem;
            }
        }
        @media (max-width: 576px) {
            .tpl-toolbar form,
            .tpl-toolbar .form-control,
            .tpl-toolbar .form-select,
            .tpl-toolbar > button {
                width: 100%;
                min-width: 0;
            }
            .tpl-toolbar > button { text-align: center; }
            .tpl-grid { grid-template-columns: 1fr; }
            .tpl-thumb { height: 160px; }
            .tpl-body { padding: 1rem 1rem 1.1rem; }
            .tpl-card:hover { transform: translateY(-3px) scale(1.01); }
        }
    </style>

    <div class="tpl-toolbar">
        <form method="GET" action="{{ route('sertifikat.index') }}">
            <select name="id_Organisasi" class="form-select" onchange="this.form.submit()">
                <option value="">Semua Organisasi</option>
                @foreach($organizations as $o)
                    <option value="{{ $o->id }}" {{ request('id_Organisasi') == $o->id ? 'selected' : '' }}>{{ $o->Nama }}</option>
                @endforeach
            </select>
        </form>

        <form action="{{ route('sertifikat.index') }}" method="GET">
            <input type="text" name="search" class="form-control" placeholder="Cari judul template..." value="{{ $search }}">
            <button type="submit" class="btn btn-outline-primary">
                <i class="bi bi-search me-1"></i> Cari
            </button>
            @if($search)
                <a href="{{ route('sertifikat.index') }}" class="btn btn-outline-secondary" title="Reset Pencarian">
                    <i class="bi bi-arrow-clockwise me-1"></i> Reset
                </a>
            @endif
        </form>

        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalForm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Template
        </button>
    </div>

    <div class="tpl-grid">
        @forelse($certificates as $c)
            <div class="tpl-card">
                <div class="tpl-thumb">
                    @if($c->is_Premium)
                        <span class="tpl-ribbon"><i class="bi bi-star-fill"></i> Premium</span>
                    @endif
                    <img src="{{ $c->Background ? asset('storage/' . $c->Background) : 'https://via.placeholder.com/400x280?text=Template' }}"
                         alt="{{ $c->Judul }}">
                </div>
                <div class="tpl-body">
                    <h6 class="tpl-title">{{ $c->Judul }}</h6>
                    <div class="tpl-meta">
                        <i class="bi bi-building"></i>
                        <span>{{ $c->organization->Nama ?? '-' }}</span>
                    </div>
                    <div class="tpl-meta">
                        <i class="bi bi-aspect-ratio"></i>
                        <span>{{ $c->Orientasi }}</span>
                        <span class="dot">•</span>
                        <span>{{ $c->Ukuran }}</span>
                    </div>
                    <div class="tpl-meta">
                        <i class="bi bi-clock-history"></i>
                        <span>Diubah {{ $c->updated_at->format('d M Y') }}</span>
                    </div>
                    <div class="tpl-actions">
                        <a href="{{ route('sertifikat.edit', $c->id) }}" class="btn btn-sm btn-success">
                            <i class="bi bi-pencil-square me-1"></i> Buka Editor
                        </a>
                        <form action="{{ route('sertifikat.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Hapus template ini?')" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">
                                <i class="bi bi-trash me-1"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-state-card">
                <i class="bi bi-file-earmark-x"></i>
                <p>Belum ada template</p>
                <small>Klik <strong>+ Tambah Template</strong> untuk membuat template pertamamu.</small>
            </div>
        @endforelse
    </div>

</section>

<!-- Modal Tambah -->
<div class="modal fade" id="modalForm" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="{{ route('sertifikat.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold" style="color: var(--sidebar-text-active);">
                    <i class="bi bi-file-earmark-plus me-2"></i>Template Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input type="text" name="Judul" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Organisasi</label>
                    <select name="id_Organisasi" class="form-select" required>
                        @foreach($organizations as $o)
                            <option value="{{ $o->id }}">{{ $o->Nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="row">
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Orientasi</label>
                        <select name="Orientasi" class="form-select">
                            <option value="Landscape">Landscape</option>
                            <option value="Portrait">Portrait</option>
                        </select>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Ukuran</label>
                        <select name="Ukuran" class="form-select">
                            <option>A4</option>
                            <option>A5</option>
                            <option>Letter</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Background (PNG/JPG/WEBP)</label>
                    <input type="file" name="Background" class="form-control" accept="image/png,image/jpeg,image/webp">
                </div>
                <div class="mb-3">
                    <label class="form-label d-flex justify-content-between align-items-center">
                        <span>Elemen Sertifikat</span>
                        <button type="button" class="btn btn-outline-success" id="btnTambahElemen">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Elemen
                        </button>
                    </label>

                    <div id="elemenWrapper" class="d-flex flex-column gap-2">
                    </div>
                    <small class="text-muted d-block mt-1">Contoh: Nama Peserta, Judul, Tanggal, QR Code, dll.</small>
                </div>
                <template id="elemenTemplate">
                    <div class="row g-2 align-items-center elemen-row p-2">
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
            </div>
            <div class="modal-footer">
                <button class="btn btn-success">
                    <i class="bi bi-check-lg me-1"></i> Simpan &amp; Buka Editor
                </button>
            </div>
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