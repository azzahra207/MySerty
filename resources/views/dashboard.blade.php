@extends('layouts.app')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')

    @php
        $totalOrganisasi = count($myOrganizations);
        $totalTemplate = $myTemplateCertificate->count();
    @endphp

    <style>
        .stat-card {
            background: var(--sidebar-bg);
            border: 1px solid var(--sidebar-border);
            border-radius: 16px;
            padding: 1.25rem 1.5rem;
            transition: transform 0.2s, box-shadow 0.2s;
            height: 100%;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px -8px rgba(0, 0, 0, 0.08);
        }
        .stat-label {
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--sidebar-text);
            letter-spacing: 0.02em;
            text-transform: uppercase;
        }
        .stat-value {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--sidebar-text-active);
            line-height: 1.2;
            margin-top: 0.25rem;
        }
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            background: var(--sidebar-active-bg);
            color: var(--sidebar-text-active);
        }

        .section-card {
            border: 1px solid var(--sidebar-border);
            border-radius: 16px;
            background: var(--sidebar-bg);
            padding: 1.5rem 1.5rem 0.5rem;
            margin-bottom: 1.5rem;
            transition: box-shadow 0.2s;
        }
        .section-card:hover {
            box-shadow: 0 8px 24px -10px rgba(0, 0, 0, 0.06);
        }
        .section-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.25rem;
        }
        .section-header h5 {
            font-weight: 600;
            font-size: 1.15rem;
            margin: 0;
            color: var(--sidebar-text-active);
        }
        .section-header .btn {
            border-radius: 10px;
            font-weight: 500;
            padding: 0.45rem 1.1rem;
            font-size: 0.85rem;
        }

        .table-clean {
            --bs-table-bg: transparent;
            margin-bottom: 0;
        }
        .table-clean thead th {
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
        .table-clean tbody td {
            vertical-align: middle;
            padding: 0.9rem 0.75rem;
            border-bottom: 1px solid var(--sidebar-border);
            font-size: 0.92rem;
        }
        .table-clean tbody tr:last-child td {
            border-bottom: none;
        }
        .table-clean tbody tr {
            transition: background 0.15s;
        }
        .table-clean tbody tr:hover {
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
        .badge-status-premium {
            font-size: 0.72rem;
            font-weight: 600;
            padding: 0.3rem 0.8rem;
            border-radius: 30px;
            background: var(--emas-tua);
            color: #fff;
        }
        .badge-status-reguler {
            font-size: 0.72rem;
            font-weight: 600;
            padding: 0.3rem 0.8rem;
            border-radius: 30px;
            background: var(--blue-light);
            color: #fff;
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

        @media (max-width: 576px) {
            .stat-value {
                font-size: 1.6rem;
            }
            .section-card {
                padding: 1rem 1rem 0.25rem;
            }
            .table-clean thead th,
            .table-clean tbody td {
                padding: 0.6rem 0.5rem;
                font-size: 0.82rem;
            }
            .org-logo-img,
            .org-logo-placeholder {
                width: 36px;
                height: 36px;
            }
            .section-header h5 {
                font-size: 1rem;
            }
            .section-header .btn {
                font-size: 0.78rem;
                padding: 0.35rem 0.85rem;
            }
        }
    </style>

   <section class="p-3">
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="stat-card d-flex align-items-center gap-3">
                <div class="stat-icon">
                    <i class="bi bi-building"></i>
                </div>
                <div>
                    <div class="stat-label">Organisasi</div>
                    <div class="stat-value">{{ $totalOrganisasi }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card d-flex align-items-center gap-3">
                <div class="stat-icon">
                    <i class="bi bi-award"></i>
                </div>
                <div>
                    <div class="stat-label">Template</div>
                    <div class="stat-value">{{ $totalTemplate }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Organisasi Card --}}
    <div class="section-card">
        <div class="section-header">
            <h5><i class="bi bi-buildings me-2"></i>Organisasi Anda</h5>
            <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#Join">
                <i class="bi bi-plus-lg me-1"></i> Join Organisasi
            </a>
        </div>
        <div class="table-responsive">
            <table class="table table-clean">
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
                    @forelse($myOrganizations as $idOrganisasi)
                        @php
                            $org = \App\Models\Organization::find($idOrganisasi);
                            $row_member = \App\Models\Member::where('id_Organisasi', $idOrganisasi)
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
                                            <a href="{{ route('organisasi.edit', $org->id) }}" class="btn btn-sm btn-primary">
                                                <i class="bi bi-gear me-1"></i> Manage
                                            </a>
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

    {{-- Sertifikat Card --}}
    <div class="section-card">
        <div class="section-header">
            <h5><i class="bi bi-file-earmark-text me-2"></i>Sertifikat Terbaru</h5>
            <a href="/sertifikat/template" class="btn btn-success btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Generate Sertifikat
            </a>
        </div>
        <div class="table-responsive">
            <table class="table table-clean">
                <thead>
                    <tr>
                        <th>No. Sertifikat</th>
                        <th>Nama Penerima</th>
                        <th>Template</th>
                        <th>Organisasi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($myTemplateCertificate as $template)
                        @php
                            $details = \App\Models\DetailsCertificate::where('id_Sertifikat', $template->id)->get();
                        @endphp
                        @foreach($details as $d)
                            <tr>
                                <td class="fw-medium" style="color: var(--sidebar-text-active);">{{ $d->NomorSertifikat }}</td>
                                <td>{{ $d->NamaPenerima }}</td>
                                <td>{{ $template->Judul }}</td>
                                <td>{{ $template->organization->Nama }}</td>
                                <td>
                                    @if($template->is_Premium == 1)
                                        <span class="badge-status-premium"><i class="bi bi-star-fill me-1"></i>Premium</span>
                                    @else
                                        <span class="badge-status-reguler">Reguler</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">
                                <i class="bi bi-file-earmark-x"></i>
                                Tidak ada riwayat pembuatan sertifikat
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Join --}}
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
</section>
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
    </script>
    @if($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var myModal = new bootstrap.Modal(document.getElementById('Join'));
            myModal.show();

            var triggerTab = document.getElementById('tab-create-btn');
            var tab = new bootstrap.Tab(triggerTab);
            tab.show();
        });
    </script>
    @endif
@endsection