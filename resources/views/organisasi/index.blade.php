@extends('layouts.app')
@section('page-title', 'Daftar Organisasi')
@section('breadcrumb', 'Organisasi / Daftar')

@section('content')
<section class="p-3">

    <style>
        .org-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 1.25rem;
        }
        .org-toolbar form {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        .org-toolbar .form-control {
            border-radius: 10px;
            border: 1.5px solid var(--sidebar-border);
            padding: 0.5rem 1rem;
            font-size: 0.88rem;
            min-width: 220px;
            background: var(--sidebar-bg);
            color: inherit;
        }
        .org-toolbar .form-control:focus {
            border-color: var(--sidebar-text-active);
            box-shadow: 0 0 0 3px rgba(29, 70, 206, 0.1);
        }
        .org-toolbar .btn {
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.85rem;
            padding: 0.45rem 1.1rem;
        }

        .org-card {
            border: 1px solid var(--sidebar-border);
            border-radius: 16px;
            background: var(--sidebar-bg);
            padding: 1.5rem 1.5rem 0.5rem;
            transition: box-shadow 0.2s;
        }
        .org-card:hover {
            box-shadow: 0 8px 24px -10px rgba(0, 0, 0, 0.06);
        }

        .table-org {
            --bs-table-bg: transparent;
            margin-bottom: 0;
        }
        .table-org thead th {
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
        .table-org tbody td {
            vertical-align: middle;
            padding: 0.9rem 0.75rem;
            border-bottom: 1px solid var(--sidebar-border);
            font-size: 0.92rem;
        }
        .table-org tbody tr:last-child td {
            border-bottom: none;
        }
        .table-org tbody tr {
            transition: background 0.15s;
        }
        .table-org tbody tr:hover {
            background: var(--sidebar-hover-bg);
        }

        .org-logo-img {
            width: 44px;
            height: 44px;
            object-fit: contain;
            border-radius: 10px;
            border: 1px solid var(--sidebar-border);
            padding: 3px;
            background: var(--sidebar-bg);
        }
        .org-logo-placeholder {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--sidebar-active-bg);
            color: var(--sidebar-text-active);
            font-weight: 700;
            font-size: 1.1rem;
            border: 1px solid var(--sidebar-border);
        }

        .badge-role {
            font-size: 0.72rem;
            font-weight: 600;
            padding: 0.3rem 0.7rem;
            border-radius: 30px;
            background: var(--sidebar-active-bg);
            color: var(--sidebar-text-active);
            letter-spacing: 0.02em;
        }

        .btn-copy-kode {
            border-radius: 8px !important;
            font-size: 0.75rem !important;
            padding: 0.3rem 0.7rem !important;
            transition: all 0.2s;
        }
        .btn-copy-kode:hover {
            background: var(--sidebar-hover-bg);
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

        .modal-content {
            border-radius: 18px;
            border: 1px solid var(--sidebar-border);
            background: var(--sidebar-bg);
        }
        .modal-header {
            border-bottom: 1px solid var(--sidebar-border);
            padding: 1.25rem 1.5rem 0.5rem;
        }
        .modal-header .nav-tabs {
            border-bottom: none;
            gap: 0.25rem;
        }
        .modal-header .nav-tabs .nav-link {
            border: none;
            color: var(--sidebar-text);
            font-weight: 500;
            font-size: 0.88rem;
            padding: 0.6rem 1.1rem;
            border-radius: 10px 10px 0 0;
            transition: all 0.2s;
        }
        .modal-header .nav-tabs .nav-link:hover {
            background: var(--sidebar-hover-bg);
            color: var(--sidebar-text-active);
        }
        .modal-header .nav-tabs .nav-link.active {
            background: var(--sidebar-active-bg);
            color: var(--sidebar-text-active);
            font-weight: 600;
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
        .input-group .btn {
            border-radius: 10px;
            border: 1.5px solid var(--sidebar-border);
        }

        .alert-info {
            border-radius: 12px;
            border: 1px solid var(--sidebar-border);
            background: var(--sidebar-active-bg);
            color: var(--sidebar-text-active);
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
        .btn-danger {
            border-radius: 10px;
            font-weight: 500;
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

        .btn-regen-kode {
            border-radius: 10px !important;
            border-color: var(--sidebar-border) !important;
            color: var(--sidebar-text) !important;
        }
        .btn-regen-kode:hover {
            background: var(--sidebar-hover-bg) !important;
            border-color: var(--sidebar-border) !important;
            color: var(--sidebar-text-active) !important;
        }

        .edit-logo-preview {
            width: 64px;
            height: 64px;
            object-fit: contain;
            border-radius: 12px;
            border: 1px solid var(--sidebar-border);
            padding: 4px;
            background: var(--sidebar-bg);
        }
        .edit-logo-placeholder {
            width: 64px;
            height: 64px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--sidebar-active-bg);
            color: var(--sidebar-text-active);
            font-weight: 700;
            font-size: 1.4rem;
            border: 1px solid var(--sidebar-border);
        }

        @media (max-width: 576px) {
            .org-card {
                padding: 1rem 1rem 0.25rem;
            }
            .table-org thead th,
            .table-org tbody td {
                padding: 0.6rem 0.5rem;
                font-size: 0.82rem;
            }
            .org-logo-img,
            .org-logo-placeholder {
                width: 36px;
                height: 36px;
            }
            .org-toolbar .form-control {
                min-width: 0;
                width: 100%;
            }
            .org-toolbar form {
                width: 100%;
            }
            .org-toolbar > a {
                width: 100%;
                text-align: center;
            }
        }
    </style>

    <div class="org-card">
        <div class="org-toolbar">
            <form action="{{ route('organisasi.index') }}" method="GET">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama organisasi..." value="{{ $search }}">
                <button type="submit" class="btn btn-sm btn-outline-primary text-nowrap">
                    <i class="bi bi-search me-1"></i> Cari
                </button>
                @if($search)
                    <a href="{{ route('organisasi.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset Pencarian">
                        <i class="bi bi-x-lg me-1"></i> Reset
                    </a>
                @endif
            </form>
            <a href="#" class="btn btn-primary btn-sm text-nowrap" data-bs-toggle="modal" data-bs-target="#Join">
                <i class="bi bi-plus-lg me-1"></i> Join Organisasi
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-org">
                <thead>
                    <tr>
                        <th style="width:50px;">No</th>
                        <th style="width:70px;">Logo</th>
                        <th>Nama Instansi</th>
                        <th>Jabatan</th>
                        <th style="width:250px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 1; @endphp
                    @forelse($myOrganizations as $org)
                        @php
                            $row_member = \App\Models\Member::where('id_Organisasi', $org->id)
                                ->where('id_User', auth()->id())
                                ->first();
                        @endphp

                        @if($org)
                            <tr>
                                <td class="fw-semibold" style="color: var(--sidebar-text);">{{ $no++ }}</td>
                                <td>
                                    @if($org->Logo)
                                        <img src="{{ asset('storage/' . $org->Logo) }}" alt="Logo {{ $org->Nama }}" class="org-logo-img">
                                    @else
                                        <div class="org-logo-placeholder">{{ strtoupper(substr($org->Nama, 0, 1)) }}</div>
                                    @endif
                                </td>
                                <td class="fw-medium">{{ $org->Nama }}</td>
                                <td>
                                    <span class="badge-role">{{ $row_member->role ?? '-' }}</span>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        @if($row_member && $row_member->role === 'Owner')
                                            <button type="button" class="btn btn-sm btn-primary btn-manage"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalEdit"
                                                    data-id="{{ $org->id }}"
                                                    data-nama="{{ $org->Nama }}"
                                                    data-kode="{{ $org->Kode }}"
                                                    data-logo="{{ $org->Logo ? asset('storage/' . $org->Logo) : '' }}">
                                                <i class="bi bi-gear me-1"></i> Manage
                                            </button>
                                        @else
                                            <form action="{{ route('organisasi.keluar', ['idOrg' => $org->id, 'idUser' => auth()->user()->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Keluar dari organisasi ini?')">
                                                @csrf
                                                <button class="btn btn-sm btn-danger">
                                                    <i class="bi bi-box-arrow-right me-1"></i> Keluar
                                                </button>
                                            </form>
                                        @endif
                                        <button type="button" class="btn btn-sm btn-outline-secondary btn-copy-kode" data-kode="{{ $org->Kode }}" title="Salin kode organisasi">
                                            <i class="bi bi-clipboard"></i> Copy Kode
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">
                                <i class="bi bi-inbox"></i>
                                Tidak ada Organisasi yang Anda ikuti
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</section>

<!-- Modal Join -->
<div class="modal fade" id="Join" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header d-block pb-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="modal-title mb-0 fw-semibold" style="color: var(--sidebar-text-active);">Organisasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <ul class="nav nav-tabs mt-3" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="tab-join-btn"
                                data-bs-toggle="tab" data-bs-target="#tab-join"
                                type="button" role="tab">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Join Organisasi
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-create-btn"
                                data-bs-toggle="tab" data-bs-target="#tab-create"
                                type="button" role="tab">
                            <i class="bi bi-plus-circle me-1"></i> Buat Baru
                        </button>
                    </li>
                </ul>
            </div>

            <div class="tab-content">

                <div class="tab-pane fade show active" id="tab-join" role="tabpanel">
                    <form id="form-join" action="{{ route('organisasi.join') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Kode Organisasi</label>
                                <div class="position-relative">
                                    <input placeholder="*********" id="kode" type="password"
                                           class="form-control" name="kode" required
                                           autocomplete="one-time-code">
                                    <span class="position-absolute top-50 end-0 translate-middle-y me-3"
                                          style="cursor: pointer;" onclick="togglekode()">
                                        <i id="eye-icon" class="bi bi-eye text-secondary fs-5"></i>
                                    </span>
                                </div>
                                <div id="kode-error" class="invalid-feedback d-block"></div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success" id="btn-join">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Join
                            </button>
                        </div>
                    </form>
                </div>

                <div class="tab-pane fade" id="tab-create" role="tabpanel">
                    <form id="form-create" action="{{ route('organisasi.store') }}"
                          method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Kode Organisasi</label>
                                <div class="input-group">
                                    <input type="text" name="Kode" id="create-kode" class="form-control font-monospace @error('Kode') is-invalid @enderror" readonly value="{{ old('Kode') }}">
                                    @error('Kode')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <button type="button" class="btn btn-outline-secondary" id="btn-copy-kode" title="Salin kode">
                                        <i class="bi bi-clipboard"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-primary btn-regen-kode" id="btn-regen-kode" title="Buat ulang kode">
                                        <i class="bi bi-arrow-clockwise"></i>
                                    </button>
                                </div>
                                <small class="text-muted d-block mt-1">
                                    Kode dibuat otomatis. Salin dan simpan — bagikan ke orang yang ingin bergabung.
                                </small>
                                <div class="invalid-feedback d-block" id="create-kode-error"></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Organisasi</label>
                                <input type="text" name="Nama" id="create-nama" class="form-control @error('Nama') is-invalid @enderror" required maxlength="100" value="{{ old('Nama') }}">
                                @error('Nama')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="invalid-feedback" id="create-nama-error"></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Logo <span class="text-muted fw-normal">(opsional)</span></label>
                                <input type="file" name="Logo" id="create-logo" class="form-control @error('Logo') is-invalid @enderror" accept="image/*">
                                @error('Logo')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <small class="text-muted d-block mt-1">Format: JPG, PNG, WEBP. Maks 2MB.</small>
                                <div class="invalid-feedback" id="create-logo-error"></div>
                            </div>

                            <div class="alert alert-info small mb-0 d-flex align-items-start gap-2">
                                <i class="bi bi-info-circle-fill mt-1"></i>
                                <span>Anda akan menjadi <strong>Owner</strong> organisasi ini.</span>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary" id="btn-create">
                                <i class="bi bi-check-lg me-1"></i> Buat Organisasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Organisasi -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formEdit" action="{{ route('organisasi.update', '__ID__') }}" data-action-template="{{ route('organisasi.update', '__ID__') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            @method('PUT')

            <div class="modal-header">
                <h5 class="modal-title fw-semibold" style="color: var(--sidebar-text-active);">
                    <i class="bi bi-pencil-square me-2"></i>Edit Organisasi
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                {{-- Preview Logo --}}
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div id="edit-logo-preview-wrap">
                        <img id="edit-logo-preview" src="" alt="Logo"
                             width="64" height="64"
                             class="edit-logo-preview d-none">
                        <div id="edit-logo-placeholder" class="edit-logo-placeholder">?</div>
                    </div>
                    <div class="flex-grow-1">
                        <label class="form-label mb-1">Logo <span class="text-muted fw-normal">(opsional)</span></label>
                        <input type="file" name="Logo" id="edit-logo"
                               class="form-control form-control-sm" accept="image/*">
                        <small class="text-muted d-block mt-1">Kosongkan jika tidak ingin mengubah.</small>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Organisasi</label>
                    <input type="text" name="Nama" id="edit-nama"
                           class="form-control" required maxlength="100">
                </div>

                <div class="mb-3">
                    <label class="form-label">Kode Organisasi</label>
                    <div class="input-group">
                        <input type="text" name="Kode" id="edit-kode"
                               class="form-control font-monospace" readonly>
                        <button type="button" class="btn btn-outline-primary btn-regen-kode"
                                id="btn-regen-kode-edit" title="Buat ulang kode">
                            <i class="bi bi-arrow-clockwise"></i>
                        </button>
                    </div>
                    <small class="text-muted d-block mt-1">
                        Kode dibuat otomatis. Regenerate akan membuat kode baru — kode lama tidak berlaku lagi.
                    </small>
                    <div class="invalid-feedback d-block" id="edit-kode-error"></div>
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

<script>
    function togglekode() {
        const input = document.getElementById('kode');
        const icon  = document.getElementById('eye-icon');
        if (!input || !icon) return;

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }

    // ===== Generator kode =====
    function generateKode(length = 15) {
        const alphabet = 'abcdefghjkmnopqrstuvwxyz23456789';
        let kode = '';
        const buf = new Uint32Array(length);
        crypto.getRandomValues(buf);
        for (let i = 0; i < length; i++) {
            kode += alphabet[buf[i] % alphabet.length];
        }
        return kode;
    }

    // ===== Modal: isi kode saat dibuka =====
    const modalJoin = document.getElementById('Join');
    const inputKodeCreate = document.getElementById('create-kode');

    modalJoin?.addEventListener('show.bs.modal', function () {
        if (inputKodeCreate && !inputKodeCreate.value) {
            inputKodeCreate.value = generateKode();
        }
    });

    // ===== Modal: tombol regenerate =====
    document.getElementById('btn-regen-kode')?.addEventListener('click', function () {
        if (inputKodeCreate) inputKodeCreate.value = generateKode();
    });

    // ===== Modal: tombol copy (ID unik) =====
    document.getElementById('btn-copy-kode-modal')?.addEventListener('click', async function () {
        const kode = inputKodeCreate?.value;
        if (!kode) return;

        try {
            await navigator.clipboard.writeText(kode);
            const icon = this.querySelector('i');
            icon.classList.remove('bi-clipboard');
            icon.classList.add('bi-check-lg', 'text-success');
            setTimeout(() => {
                icon.classList.remove('bi-check-lg', 'text-success');
                icon.classList.add('bi-clipboard');
            }, 1500);
        } catch (err) {
            inputKodeCreate.select();
            document.execCommand('copy');
            alert('Kode disalin: ' + kode);
        }
    });

    // ===== Tabel: tombol copy per baris (class) =====
    document.querySelectorAll('.btn-copy-kode').forEach(function (btn) {
        btn.addEventListener('click', async function () {
            const kode = this.dataset.kode;
            if (!kode) return;

            try {
                await navigator.clipboard.writeText(kode);
                const original = this.innerHTML;
                this.innerHTML = '<i class="bi bi-check-lg"></i> Tersalin';
                this.classList.add('btn-success');
                this.classList.remove('btn-outline-secondary');
                setTimeout(() => {
                    this.innerHTML = original;
                    this.classList.remove('btn-success');
                    this.classList.add('btn-outline-secondary');
                }, 1500);
            } catch (err) {
                const ta = document.createElement('textarea');
                ta.value = kode;
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.select();
                try {
                    document.execCommand('copy');
                    alert('Kode disalin: ' + kode);
                } catch (e) {
                    alert('Gagal menyalin. Kode: ' + kode);
                }
                document.body.removeChild(ta);
            }
        });
    });

    document.getElementById('btn-regen-kode-edit')?.addEventListener('click', function () {
        if (!confirm('Buat ulang kode? Kode lama tidak akan berlaku lagi.')) return;
        const input = document.getElementById('edit-kode');
        if (input) input.value = generateKode();
    });

    const modalEdit = document.getElementById('modalEdit');
    modalEdit?.addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        if (!btn) return;

        const id   = btn.getAttribute('data-id');
        const nama = btn.getAttribute('data-nama') || '';
        const kode = btn.getAttribute('data-kode') || '';
        const logo = btn.getAttribute('data-logo');

        // Isi field dengan data lama
        document.getElementById('edit-nama').value = nama;
        document.getElementById('edit-kode').value = kode;
        document.getElementById('edit-kode-error').textContent = '';

        // Patch action dari template (idempoten, bisa dipanggil berkali-kali)
        const form = document.getElementById('formEdit');
        form.action = form.dataset.actionTemplate.replace('__ID__', id);

        // Preview logo
        const img = document.getElementById('edit-logo-preview');
        const ph  = document.getElementById('edit-logo-placeholder');
        if (logo) {
            img.src = logo;
            img.classList.remove('d-none');
            ph.classList.add('d-none');
        } else {
            img.classList.add('d-none');
            ph.classList.remove('d-none');
            ph.textContent = (nama || '?').charAt(0).toUpperCase();
        }

        // Reset file input supaya tidak bawa file dari sesi sebelumnya
        document.getElementById('edit-logo').value = '';
    });
</script>
@if($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Buka modal Join
        var myModal = new bootstrap.Modal(document.getElementById('Join'));
        myModal.show();

        // Pindah ke tab "Buat Baru"
        var triggerTab = document.getElementById('tab-create-btn');
        var tab = new bootstrap.Tab(triggerTab);
        tab.show();
    });
</script>
@endif
@endsection