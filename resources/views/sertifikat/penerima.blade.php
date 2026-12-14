@extends('layouts.app')
@section('page-title', 'Penerima Sertifikat')
@section('breadcrumb', 'Sertifikat / Penerima')

@section('content')
<section class="p-3">

    <style>
        /* ===== Filter bar ===== */
        .penerima-filter {
            border: 1px solid var(--sidebar-border);
            border-radius: 16px;
            background: var(--sidebar-bg);
            padding: 1.1rem 1.25rem;
            margin-bottom: 1.25rem;
            transition: box-shadow 0.2s;
        }
        .penerima-filter:hover {
            box-shadow: 0 8px 24px -10px rgba(0, 0, 0, 0.06);
        }
        .penerima-filter form {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem;
        }
        .penerima-filter .form-control,
        .penerima-filter .form-select {
            border-radius: 10px;
            border: 1.5px solid var(--sidebar-border);
            padding: 0.5rem 1rem;
            font-size: 0.88rem;
            background: var(--sidebar-bg);
            color: inherit;
            transition: border-color 0.2s, box-shadow 0.2s, transform 0.15s;
            width: auto;
        }
        .penerima-filter .form-control:focus,
        .penerima-filter .form-select:focus {
            border-color: var(--sidebar-text-active);
            box-shadow: 0 0 0 3px rgba(29, 70, 206, 0.1);
            transform: translateY(-1px);
        }
        .penerima-filter .form-control {
            min-width: 200px;
            flex-grow: 1;
        }
        .penerima-filter .form-select {
            min-width: 160px;
        }
        .penerima-filter .btn {
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.85rem;
            padding: 0.45rem 1.1rem;
            white-space: nowrap;
            transition: transform 0.15s;
        }
        .penerima-filter .btn:hover {
            transform: translateY(-1px);
        }

        /* ===== Table card ===== */
        .penerima-card {
            border: 1px solid var(--sidebar-border);
            border-radius: 16px;
            background: var(--sidebar-bg);
            padding: 1.5rem 1.5rem 0.5rem;
            transition: box-shadow 0.2s;
        }
        .penerima-card:hover {
            box-shadow: 0 8px 24px -10px rgba(0, 0, 0, 0.06);
        }

        .table-penerima {
            --bs-table-bg: transparent;
            margin-bottom: 0;
        }
        .table-penerima thead th {
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: var(--sidebar-text);
            border-bottom: 2px solid var(--sidebar-border);
            background: transparent;
            padding: 0.85rem 0.75rem;
            white-space: nowrap;
        }
        .table-penerima tbody td {
            vertical-align: middle;
            padding: 0.9rem 0.75rem;
            border-bottom: 1px solid var(--sidebar-border);
            font-size: 0.92rem;
        }
        .table-penerima tbody tr:last-child td {
            border-bottom: none;
        }
        .table-penerima tbody tr {
            transition: background 0.15s;
        }
        .table-penerima tbody tr:hover {
            background: var(--sidebar-hover-bg);
        }

        .nomor-sertifikat {
            font-family: 'SFMono-Regular', Consolas, monospace;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--sidebar-text-active);
            letter-spacing: 0.02em;
        }

        .penerima-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--sidebar-active-bg);
            color: var(--sidebar-text-active);
            font-weight: 700;
            font-size: 0.8rem;
            margin-right: 0.55rem;
            flex-shrink: 0;
        }
        .penerima-name-cell {
            display: flex;
            align-items: center;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: var(--sidebar-text);
            font-size: 0.95rem;
        }
        .empty-state i {
            font-size: 2.8rem;
            display: block;
            margin-bottom: 0.85rem;
            opacity: 0.4;
        }

        /* ===== Pagination ===== */
        .pagination-wrap {
            margin-top: 1.25rem;
            padding-top: 1rem;
            border-top: 1px solid var(--sidebar-border);
        }
        .pagination-wrap .pagination {
            margin-bottom: 0;
            flex-wrap: wrap;
            gap: 0.15rem;
            justify-content: flex-end;
        }
        .pagination-wrap .page-link {
            border-radius: 8px !important;
            border: 1px solid var(--sidebar-border);
            color: var(--sidebar-text);
            font-size: 0.82rem;
            padding: 0.35rem 0.7rem;
            margin: 0 1px;
            transition: all 0.15s;
            background: var(--sidebar-bg);
        }
        .pagination-wrap .page-link:hover {
            background: var(--sidebar-hover-bg);
            border-color: var(--sidebar-border);
            color: var(--sidebar-text-active);
        }
        .pagination-wrap .page-item.active .page-link {
            background: var(--sidebar-text-active);
            border-color: var(--sidebar-text-active);
            color: #fff;
        }
        .pagination-wrap .page-item.disabled .page-link {
            color: var(--sidebar-text);
            opacity: 0.45;
            background: transparent;
        }

        /* ===== Modal ===== */
        .modal-content {
            border-radius: 18px;
            border: 1px solid var(--sidebar-border);
            background: var(--sidebar-bg);
        }
        .modal-header {
            border-bottom: 1px solid var(--sidebar-border);
            padding: 1.25rem 1.5rem 0.75rem;
            background: linear-gradient(135deg, var(--sidebar-active-bg), transparent);
        }
        .modal-body   { padding: 1.5rem; }
        .modal-footer {
            border-top: 1px solid var(--sidebar-border);
            padding: 1rem 1.5rem;
        }
        .modal-footer .btn {
            border-radius: 10px;
            font-weight: 500;
            padding: 0.5rem 1.5rem;
        }

        .form-control, .form-select {
            border-radius: 10px;
            border: 1.5px solid var(--sidebar-border);
            padding: 0.6rem 1rem;
            font-size: 0.92rem;
            transition: border-color 0.2s, box-shadow 0.2s;
            background: var(--sidebar-bg);
            color: inherit;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--sidebar-text-active);
            box-shadow: 0 0 0 3px rgba(29, 70, 206, 0.1);
        }
        .form-label {
            font-weight: 500;
            font-size: 0.88rem;
            color: var(--sidebar-text);
            margin-bottom: 0.35rem;
        }

        /* ===== Buttons ===== */
        .btn-primary {
            background: var(--sidebar-text-active);
            border-color: var(--sidebar-text-active);
            border-radius: 10px;
            font-weight: 500;
        }
        .btn-primary:hover {
            background: #163a9e;
            border-color: #163a9e;
        }
        .btn-success {
            background: #1e9e5e;
            border-color: #1e9e5e;
            border-radius: 10px;
            font-weight: 500;
        }
        .btn-success:hover {
            background: #178a51;
            border-color: #178a51;
        }
        .btn-danger {
            border-radius: 10px;
            font-weight: 500;
        }
        .btn-info {
            background: var(--blue-light);
            border-color: var(--blue-light);
            border-radius: 10px;
            font-weight: 500;
        }
        .btn-info:hover {
            background: #0f96d4;
            border-color: #0f96d4;
        }
        .btn-warning {
            background: var(--emas-tua);
            border-color: var(--emas-tua);
            color: #fff;
            border-radius: 10px;
            font-weight: 500;
        }
        .btn-warning:hover {
            background: #b07a12;
            border-color: #b07a12;
            color: #fff;
        }
        .btn-outline-primary {
            border-radius: 10px;
            border-color: var(--sidebar-text-active);
            color: var(--sidebar-text-active);
        }
        .btn-outline-primary:hover {
            background: var(--sidebar-active-bg);
            border-color: var(--sidebar-text-active);
            color: var(--sidebar-text-active);
        }
        .btn-outline-secondary {
            border-radius: 10px;
            border-color: var(--sidebar-border);
            color: var(--sidebar-text);
        }
        .btn-outline-secondary:hover {
            background: var(--sidebar-hover-bg);
            border-color: var(--sidebar-border);
            color: var(--sidebar-text-active);
        }

        .btn-group-aksi .btn {
            border-radius: 9px !important;
            font-size: 0.78rem;
            font-weight: 500;
            padding: 0.35rem 0.75rem;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .btn-group-aksi .btn:hover {
            transform: translateY(-1px);
        }

        /* ===== Responsive ===== */
        @media (max-width: 768px) {
            .penerima-filter form { flex-direction: column; align-items: stretch; }
            .penerima-filter .form-control,
            .penerima-filter .form-select,
            .penerima-filter .btn { width: 100%; min-width: 0; }
        }
        @media (max-width: 576px) {
            .penerima-card { padding: 1rem 1rem 0.25rem; }
            .table-penerima thead th,
            .table-penerima tbody td { padding: 0.6rem 0.5rem; font-size: 0.82rem; }
            .penerima-avatar { width: 28px; height: 28px; font-size: 0.7rem; }
            .pagination-wrap .pagination { justify-content: center; }
        }
    </style>

    {{-- Filter Bar --}}
    <div class="penerima-filter">
        <form action="{{ route('sertifikat.penerima') }}" method="GET">

            <select name="id_Organisasi" class="form-select" onchange="this.form.submit()">
                <option value="">Semua Organisasi</option>
                @foreach($myOrganizations as $org)
                    <option value="{{ $org->id }}" {{ request('id_Organisasi') == $org->id ? 'selected' : '' }}>
                        {{ $org->Nama }}
                    </option>
                @endforeach
            </select>

            <select name="id_Sertifikat" class="form-select" onchange="this.form.submit()">
                <option value="">Semua Template</option>
                @foreach($myTemplates as $tpl)
                    <option value="{{ $tpl->id }}" {{ request('id_Sertifikat') == $tpl->id ? 'selected' : '' }}>
                        {{ $tpl->Judul }}
                    </option>
                @endforeach
            </select>

            <input type="text" name="search" class="form-control" placeholder="Cari Nama Penerima..." value="{{ $search }}">

            <button type="submit" class="btn btn-outline-primary">
                <i class="bi bi-search me-1"></i> Cari
            </button>

            @if($search || request('id_Organisasi') || request('id_Sertifikat'))
                <a href="{{ route('sertifikat.penerima') }}" class="btn btn-outline-secondary" title="Reset Pencarian">
                    <i class="bi bi-arrow-clockwise me-1"></i> Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Table Card --}}
    <div class="penerima-card">
        <div class="table-responsive">
            <table class="table table-penerima">
                <thead>
                    <tr>
                        <th style="width:180px;">No. Sertifikat</th>
                        <th>Nama Penerima</th>
                        <th>Judul Template</th>
                        <th>Organisasi</th>
                        <th style="width:220px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($details as $d)
                    <tr>
                        <td><span class="nomor-sertifikat">{{ $d->NomorSertifikat }}</span></td>
                        <td>
                            <div class="penerima-name-cell">
                                <span class="penerima-avatar">{{ strtoupper(substr($d->NamaPenerima, 0, 1)) }}</span>
                                <span class="fw-medium">{{ $d->NamaPenerima }}</span>
                            </div>
                        </td>
                        <td>{{ $d->certificate->Judul }}</td>
                        <td>{{ $d->certificate->organization->Nama }}</td>
                        <td>
                            <div class="d-flex flex-wrap gap-1 btn-group-aksi">
                                <a href="{{ route('sertifikat.edit', $d->id_Sertifikat) }}?cari_nama={{ urlencode($d->NamaPenerima) }}" class="btn btn-sm btn-info text-white" target="_blank">
                                    <i class="bi bi-eye me-1"></i> Preview
                                </a>
                                <button type="button" class="btn btn-sm btn-warning text-white btn-edit"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEdit"
                                        data-id="{{ $d->id }}"
                                        data-nama="{{ $d->NamaPenerima }}"
                                        data-nomor="{{ $d->NomorSertifikat }}"
                                        data-email="{{ $d->Email }}">
                                    <i class="bi bi-pencil me-1"></i> Edit
                                </button>
                                <form action="{{ route('penerima.destroy', $d->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data penerima ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash me-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="empty-state">
                            <i class="bi bi-inbox"></i>
                            Tidak ada Penerima Sertifikat yang pernah Anda buat
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($details->hasPages())
        <div class="pagination-wrap">
            {{ $details->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>

</section>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formEditPenerima" action="{{ route('sertifikat.update-penerima', '__ID__') }}" data-action-template="{{ route('sertifikat.update-penerima', '__ID__') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-semibold" style="color: var(--sidebar-text-active);">
                    <i class="bi bi-pencil-square me-2"></i>Edit Penerima
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nama Penerima</label>
                    <input type="text" name="NamaPenerima" id="editNama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nomor Sertifikat</label>
                    <input type="text" name="NomorSertifikat" id="editNomor" class="form-control font-monospace" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email Penerima</label>
                    <input type="text" name="Email" id="editEmail" class="form-control font-monospace" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-lg me-1"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const modalEdit = document.getElementById('modalEdit');
    const formEdit = document.getElementById('formEditPenerima');
    modalEdit.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const nama = button.getAttribute('data-nama');
        const nomor = button.getAttribute('data-nomor');
        const email = button.getAttribute('data-email');

        document.getElementById('editNama').value = nama;
        document.getElementById('editNomor').value = nomor;
        document.getElementById('editEmail').value = email;

        const actionTemplate = formEdit.getAttribute('data-action-template');
        formEdit.action = actionTemplate.replace('__ID__', id);
    });
});
</script>
@endpush