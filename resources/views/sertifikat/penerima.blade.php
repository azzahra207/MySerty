@extends('layouts.app')
@section('page-title', 'Penerima Sertifikat')
@section('breadcrumb', 'Sertifikat / Penerima')

@section('content')
{{-- Tabel: details_certificate (id, id_Sertifikat, NamaPenerima, NomorSertifikat, Elemen) --}}
<div class="konten-dalam">
<div class="kartu-tema">
    <div class="row g-2 align-items-center mb-3">
        
        <!-- BAGIAN KIRI: Filter & Pencarian -->
        <div class="col-12">
            <form action="{{ route('sertifikat.penerima') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2">
                
                <!-- Filter Organisasi -->
                <select name="id_Organisasi" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                    <option value="">Semua Organisasi</option>
                    @foreach($myOrganizations as $org)
                        <option value="{{ $org->id }}" {{ request('id_Organisasi') == $org->id ? 'selected' : '' }}>
                            {{ $org->Nama }}
                        </option>
                    @endforeach
                </select>

                <!-- Filter Template -->
                <select name="id_Sertifikat" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                    <option value="">Semua Template</option>
                    @foreach($myTemplates as $tpl)
                        <option value="{{ $tpl->id }}" {{ request('id_Sertifikat') == $tpl->id ? 'selected' : '' }}>
                            {{ $tpl->Judul }}
                        </option>
                    @endforeach
                </select>

                <!-- Input Pencarian -->
                <input type="text" name="search" class="form-control form-control-sm flex-grow-1" style="min-width: 200px; max-width: 340px;" placeholder="Cari Nama Penerima..." value="{{ $search }}">

                <!-- Tombol Cari -->
                <button type="submit" class="btn btn-sm btn-navy text-nowrap px-3"><i class="bi bi-search me-1"></i> Cari</button>

                <!-- Tombol Reset -->
                @if($search || request('id_Organisasi') || request('id_Sertifikat'))
                    <a href="{{ route('sertifikat.penerima') }}" class="btn btn-sm btn-outline-emas text-nowrap" title="Reset Pencarian">
                        Reset
                    </a>
                @endif
            </form>
        </div>

    </div>

    <div class="table-responsive">
        <table class="table tabel-tema table-hover align-middle">
            <thead>
                <tr>
                    <th>No. Sertifikat</th>
                    <th>Nama Penerima</th>
                    <th>Judul Template</th>
                    <th>Organisasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($details as $d)
                <tr>
                    <td><span class="nomor-sertif">{{ $d->NomorSertifikat }}</span></td>
                    <td class="fw-semibold" style="color:#1e2a3e;">{{ $d->NamaPenerima }}</td>
                    <td>{{ $d->certificate->Judul }}</td>
                    <td>{{ $d->certificate->organization->Nama }}</td>
                    <td>
                        <a href="{{ route('sertifikat.edit', $d->id_Sertifikat) }}?cari_nama={{ urlencode($d->NamaPenerima) }}" class="btn btn-sm btn-info text-white" target="_blank">
                            Preview
                        </a>
                        <button type="button" class="btn btn-sm btn-warning text-white btn-edit" 
                                data-bs-toggle="modal" 
                                data-bs-target="#modalEdit"
                                data-id="{{ $d->id }}"
                                data-nama="{{ $d->NamaPenerima }}"
                                data-nomor="{{ $d->NomorSertifikat }}">
                            Edit
                        </button>
                        <form action="{{route('penerima.destroy',$d->id)}}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data penerima ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        Tidak ada Penerima Sertifikat yang pernah Anda buat
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Paginasi (jika ada) -->
    <div class="mt-3">
        {{ $details->links() }}
    </div>
</div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
            <form id="formEditPenerima" action="{{ route('sertifikat.update-penerima', '__ID__') }}" data-action-template="{{ route('sertifikat.update-penerima', '__ID__') }}" method="POST" enctype="multipart/form-data" class="modal-content">            
            @csrf @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">Edit Penerima</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nama Penerima</label>
                    <input type="text" name="NamaPenerima" id="editNama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nomor Sertifikat</label>
                    <input type="text" name="NomorSertifikat" id="editNomor" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-emas px-4">Simpan</button>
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

        // Isi form modal
        document.getElementById('editNama').value = nama;
        document.getElementById('editNomor').value = nomor;

        // Ubah action form (sesuaikan route update kamu)
        const actionTemplate = formEdit.getAttribute('data-action-template');
        formEdit.action = actionTemplate.replace('__ID__', id);
    });
});
</script>
@endpush