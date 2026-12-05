@extends('layouts.app')
@section('page-title', 'Member')
@section('breadcrumb', 'Organisasi / Member')

@section('content')
<section class="p-3">

    <style>
        .member-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 1.25rem;
        }
        .member-toolbar form {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem;
        }
        .member-toolbar .form-control,
        .member-toolbar .form-select {
            border-radius: 10px;
            border: 1.5px solid var(--sidebar-border);
            padding: 0.5rem 1rem;
            font-size: 0.88rem;
            background: var(--sidebar-bg);
            color: inherit;
            transition: border-color 0.2s, box-shadow 0.2s;
            width: auto;
        }
        .member-toolbar .form-control:focus,
        .member-toolbar .form-select:focus {
            border-color: var(--sidebar-text-active);
            box-shadow: 0 0 0 3px rgba(29, 70, 206, 0.1);
        }
        .member-toolbar .form-control {
            min-width: 200px;
        }
        .member-toolbar .form-select {
            min-width: 170px;
        }
        .member-toolbar .btn {
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.85rem;
            padding: 0.45rem 1.1rem;
            white-space: nowrap;
        }

        .member-card {
            border: 1px solid var(--sidebar-border);
            border-radius: 16px;
            background: var(--sidebar-bg);
            padding: 1.5rem 1.5rem 0.5rem;
            transition: box-shadow 0.2s;
        }
        .member-card:hover {
            box-shadow: 0 8px 24px -10px rgba(0, 0, 0, 0.06);
        }

        .table-member {
            --bs-table-bg: transparent;
            margin-bottom: 0;
        }
        .table-member thead th {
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
        .table-member tbody td {
            vertical-align: middle;
            padding: 0.9rem 0.75rem;
            border-bottom: 1px solid var(--sidebar-border);
            font-size: 0.92rem;
        }
        .table-member tbody tr:last-child td {
            border-bottom: none;
        }
        .table-member tbody tr {
            transition: background 0.15s;
        }
        .table-member tbody tr:hover {
            background: var(--sidebar-hover-bg);
        }

        .member-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--sidebar-active-bg);
            color: var(--sidebar-text-active);
            font-weight: 700;
            font-size: 0.85rem;
            margin-right: 0.6rem;
            vertical-align: middle;
            flex-shrink: 0;
        }
        .member-name-cell {
            display: flex;
            align-items: center;
        }

        .badge-role-admin {
            font-size: 0.72rem;
            font-weight: 600;
            padding: 0.3rem 0.75rem;
            border-radius: 30px;
            background: var(--sidebar-active-bg);
            color: var(--sidebar-text-active);
            letter-spacing: 0.02em;
        }
        .badge-role-owner {
            font-size: 0.72rem;
            font-weight: 600;
            padding: 0.3rem 0.75rem;
            border-radius: 30px;
            background: var(--emas-tua);
            color: #fff;
            letter-spacing: 0.02em;
        }

        .empty-state {
            text-align: center;
            padding: 2.5rem 1rem;
            color: var(--sidebar-text);
            font-size: 0.95rem;
        }
        .empty-state i {
            font-size: 2.5rem;
            display: block;
            margin-bottom: 0.75rem;
            opacity: 0.4;
        }

        .pagination-wrap {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-top: 1.25rem;
            padding-top: 1rem;
            border-top: 1px solid var(--sidebar-border);
        }
        .pagination-wrap .text-muted {
            font-size: 0.82rem;
        }
        .pagination-wrap .pagination {
            margin-bottom: 0;
            flex-wrap: wrap;
            gap: 0.15rem;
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

        .modal-content {
            border-radius: 18px;
            border: 1px solid var(--sidebar-border);
            background: var(--sidebar-bg);
        }
        .modal-header {
            border-bottom: 1px solid var(--sidebar-border);
            padding: 1.25rem 1.5rem 0.75rem;
        }
        .modal-body {
            padding: 1.5rem;
        }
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

        .alert-warning {
            border-radius: 12px;
            border: 1px solid var(--sidebar-border);
            background: #fff8e6;
            color: #8a6d1f;
            font-size: 0.85rem;
        }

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
        .btn-danger {
            border-radius: 10px;
            font-weight: 500;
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

        @media (max-width: 576px) {
            .member-card {
                padding: 1rem 1rem 0.25rem;
            }
            .table-member thead th,
            .table-member tbody td {
                padding: 0.6rem 0.5rem;
                font-size: 0.82rem;
            }
            .member-toolbar form {
                width: 100%;
            }
            .member-toolbar .form-control,
            .member-toolbar .form-select {
                min-width: 0;
                width: 100%;
            }
            .member-toolbar > button {
                width: 100%;
                text-align: center;
            }
            .member-avatar {
                width: 30px;
                height: 30px;
                font-size: 0.75rem;
            }
            .pagination-wrap {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>

    <div class="member-card">
        <div class="member-toolbar">
            <form action="{{ route('organisasi.member') }}" method="GET">
                <select name="organisasi_id" class="form-select" onchange="this.form.submit()">
                    <option value="all">Semua Organisasi</option>
                    @foreach($organizations as $o)
                        <option value="{{ $o->id }}" {{ $organisasiId == $o->id ? 'selected' : '' }}>
                            {{ $o->Nama }}
                        </option>
                    @endforeach
                </select>

                <input type="text" name="search" class="form-control" placeholder="Cari nama / email..." value="{{ $search }}">

                <button type="submit" class="btn btn-outline-primary">
                    <i class="bi bi-search me-1"></i> Cari
                </button>

                @if($search || ($organisasiId && $organisasiId !== 'all'))
                    <a href="{{ route('organisasi.member') }}" class="btn btn-outline-secondary" title="Reset Filter">
                        <i class="bi bi-arrow-clockwise me-1"></i> Reset
                    </a>
                @endif
            </form>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-person-plus me-1"></i> Tambah Member
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-member">
                <thead>
                    <tr>
                        <th style="width:50px;">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Organisasi</th>
                        <th>Role</th>
                        <th style="width:210px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $index => $m)
                    <tr>
                        <td class="fw-semibold" style="color: var(--sidebar-text);">{{ $members->firstItem() + $index }}</td>
                        <td>
                            <div class="member-name-cell">
                                <span class="member-avatar">
                                    @if($m->user->foto)
                                        <img src="{{ asset('storage/' . $m->user->foto) }}" alt="" class="rounded-circle h-100" style="object-fit: cover">
                                    @else
                                        {{ strtoupper(substr($m->user->name, 0, 1)) }}
                                    @endif
                                </span>
                                <span class="fw-medium">{{ $m->user->name ?? '-' }}</span>
                            </div>
                        </td>
                        <td>{{ $m->user->email ?? '-' }}</td>
                        <td>{{ $m->organization->Nama ?? '-' }}</td>
                        <td>
                            @if($m->role === 'Owner')
                                <span class="badge-role-owner">Owner</span>
                            @else
                                <span class="badge-role-admin">{{ $m->role }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <button type="button" class="btn btn-sm btn-warning btn-ubah-role"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalUbahRole"
                                        data-id="{{ $m->id }}"
                                        data-nama="{{ $m->user->name ?? '-' }}"
                                        data-role="{{ $m->role }}">
                                    <i class="bi bi-arrow-repeat me-1"></i> Ubah Role
                                </button>

                                <form action="{{ route('organisasi.keluar', ['idOrg' => $m->id_Organisasi, 'idUser' => $m->id_User]) }}" method="POST" class="d-inline" onsubmit="return confirm('Keluarkan dari organisasi?')">
                                    @csrf
                                    <button class="btn btn-sm btn-danger">
                                        <i class="bi bi-person-x me-1"></i> Keluarkan
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="empty-state">
                            <i class="bi bi-people"></i>
                            @if($search)
                                Member dengan nama/email "{{ $search }}" tidak ditemukan.
                            @else
                                Belum ada data member.
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($members->hasPages())
        <div class="pagination-wrap">
            <div class="text-muted">
                Menampilkan {{ $members->firstItem() }} - {{ $members->lastItem() }} dari {{ $members->total() }} anggota
            </div>
            <div>
                {{ $members->links('pagination::bootstrap-5') }}
            </div>
        </div>
        @endif
    </div>

</section>

<!-- Modal Ubah Role -->
<div class="modal fade" id="modalUbahRole" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formUbahRole" action="{{ route('organisasi.ubah.role', ['id' => '__ID__']) }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-semibold" style="color: var(--sidebar-text-active);">
                    <i class="bi bi-person-gear me-2"></i>Ubah Role Member
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">Ubah role untuk: <strong id="ubah-nama" style="color: var(--sidebar-text-active);"></strong></p>
                <div class="mb-3">
                    <label class="form-label">Role Baru</label>
                    <select name="role" id="ubah-role-select" class="form-select" required>
                        <option value="Admin">Admin</option>
                        <option value="Owner">Owner</option>
                    </select>
                </div>
                <div id="warning-transfer" class="alert alert-warning d-none mb-0 small d-flex align-items-start gap-2">
                    <i class="bi bi-exclamation-triangle-fill mt-1"></i>
                    <span>Mengangkat anggota ini sebagai Owner akan <strong>menurunkan jabatan Anda menjadi Admin</strong>.</span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('modalUbahRole').addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const memberId = button.getAttribute('data-id');
        const memberName = button.getAttribute('data-nama');
        const currentRole = button.getAttribute('data-role');
        const form = document.getElementById('formUbahRole');
        form.action = form.action.replace('__ID__', memberId);
        document.getElementById('ubah-nama').textContent = memberName;
        document.getElementById('ubah-role-select').value = currentRole;
        document.getElementById('warning-transfer').classList.add('d-none');
    });

    document.getElementById('ubah-role-select').addEventListener('change', function() {
        const warningBox = document.getElementById('warning-transfer');
        if (this.value === 'Owner') {
            warningBox.classList.remove('d-none');
        } else {
            warningBox.classList.add('d-none');
        }
    });
</script>
@endpush
@endsection