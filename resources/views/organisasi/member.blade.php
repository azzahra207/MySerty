@extends('layouts.app')
@section('page-title', 'Member')
@section('breadcrumb', 'Organisasi / Member')

@section('content')
<div class="konten-dalam">
<div class="kartu-tema">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <div class="d-flex gap-2 flex-wrap">
           <form action="{{ route('organisasi.member') }}" method="GET" class="d-flex flex-wrap gap-2">
                <select name="organisasi_id" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                    <option value="all">Semua Organisasi</option>
                    @foreach($organizations as $o) 
                        <option value="{{ $o->id }}" {{ $organisasiId == $o->id ? 'selected' : '' }}>
                            {{ $o->Nama }}
                        </option>
                    @endforeach
                </select>

                <input type="text" name="search" class="form-control form-control-sm w-auto" placeholder="Cari nama / email..." value="{{ $search }}">
                
                <button type="submit" class="btn btn-sm btn-navy px-3">
                    <i class="bi bi-search me-1"></i> Cari
                </button>
                
                @if($search || ($organisasiId && $organisasiId !== 'all'))
                    <a href="{{ route('organisasi.member') }}" class="btn btn-sm btn-outline-emas" title="Reset Filter">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                @endif
            </form>
        </div>
        <button class="btn btn-emas btn-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah Member</button>
    </div>

    <div class="table-responsive">
        <table class="table tabel-tema table-hover">
            <thead>
                <tr><th>No</th><th>Nama</th><th>Email</th><th>Organisasi</th><th>Role</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($members as $index => $m)
                <tr>
                    <td class="fw-semibold" style="color:#1e2a3e;">{{ $members->firstItem() + $index }}</td>
                    <td class="fw-semibold" style="color:#1e2a3e;">{{ $m->user->name ?? '-' }}</td>
                    <td>{{ $m->user->email ?? '-' }}</td>
                    <td>{{ $m->organization->Nama ?? '-' }}</td>
                    <td>
                        <span class="badge {{ $m->role === 'Owner' ? 'badge-navy' : 'badge-emas' }} rounded-pill px-3 py-1">
                            {{ $m->role }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1 flex-wrap">
                            <button type="button" class="btn btn-sm btn-emas btn-ubah-role" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalUbahRole"
                                    data-id="{{ $m->id }}"
                                    data-nama="{{ $m->user->name ?? '-' }}"
                                    data-role="{{ $m->role }}">
                                Ubah Role
                            </button>
                            
                            <form action="{{route('organisasi.keluar',['idOrg' => $m->id_Organisasi,'idUser' => $m->id_User])}}" method="POST" class="d-inline" onsubmit="return confirm('Keluarkan dari organisasi?')">
                                @csrf 
                                <button class="btn btn-sm btn-outline-danger">Keluarkan</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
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

    {{-- TAMBAHKAN PAGINATION DI SINI --}}
    @if($members->hasPages())
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
        <div class="text-muted small">
            Menampilkan {{ $members->firstItem() }} - {{ $members->lastItem() }} dari {{ $members->total() }} anggota
        </div>
        <div>
            {{ $members->links('pagination::bootstrap-5') }}
        </div>
    </div>
    @endif
</div>
</div>
<!-- Modal Ubah Role -->
<div class="modal fade modal-tema" id="modalUbahRole" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
    <form id="formUbahRole" action="{{ route('organisasi.ubah.role', ['id' => '__ID__']) }}" method="POST" class="modal-content">            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Ubah Role Member</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Ubah role untuk: <strong id="ubah-nama" style="color:#1e2a3e;"></strong></p>
                <div class="mb-3">
                    <label class="form-label">Role Baru</label>
                    <select name="role" id="ubah-role-select" class="form-select" required>
                        <option value="Admin">Admin</option>
                        <option value="Owner">Owner</option>
                    </select>
                </div>
                <!-- Peringatan Transfer Kepemilikan -->
                <div id="warning-transfer" class="alert alert-krem d-none mb-0 small">
                    <i class="bi bi-exclamation-triangle me-1" style="color:#8a6d1a;"></i> 
                    Mengangkat anggota ini sebagai Owner akan <strong>menurunkan jabatan Anda menjadi Admin</strong>.
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-emas px-4">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
        document.getElementById('modalUbahRole').addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const memberId = button.getAttribute('data-id');
        const form = document.getElementById('formUbahRole');
        form.action = form.action.replace('__ID__', memberId);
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