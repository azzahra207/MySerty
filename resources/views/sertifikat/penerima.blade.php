@extends('layouts.app')
@section('page-title', 'Penerima Sertifikat')
@section('breadcrumb', 'Sertifikat / Penerima')

@section('content')
{{-- Tabel: details_certificate (id, id_Sertifikat, NamaPenerima, NomorSertifikat, Elemen) --}}
<div class="card">
    <div class="row g-2 align-items-center mb-3">
        
        <!-- BAGIAN KIRI: Filter & Pencarian -->
        <div class="col-12 col-md-8 col-lg-9">
            <form action="{{ route('sertifikat.penerima') }}" method="GET" class="d-flex flex-wrap flex-md-nowrap align-items-center gap-2">
                
                <!-- Filter Organisasi -->
                <select name="id_Organisasi" class="form-select w-auto" onchange="this.form.submit()">
                    <option value="">Semua Organisasi</option>
                    @foreach($myOrganizations as $org)
                        <option value="{{ $org->id }}" {{ request('id_Organisasi') == $org->id ? 'selected' : '' }}>
                            {{ $org->Nama }}
                        </option>
                    @endforeach
                </select>

                <!-- Filter Template -->
                <select name="id_Sertifikat" class="form-select w-auto" onchange="this.form.submit()">
                    <option value="">Semua Template</option>
                    @foreach($myTemplates as $tpl)
                        <option value="{{ $tpl->id }}" {{ request('id_Sertifikat') == $tpl->id ? 'selected' : '' }}>
                            {{ $tpl->Judul }}
                        </option>
                    @endforeach
                </select>

                <!-- Input Pencarian -->
                <input type="text" name="search" class="form-control form-control-sm flex-grow-1" style="min-width: 200px;" placeholder="Cari Nama Penerima..." value="{{ $search }}">

                <!-- Tombol Cari -->
                <button type="submit" class="btn btn-sm btn-outline-primary text-nowrap">Cari</button>

                <!-- Tombol Reset -->
                @if($search || request('id_Organisasi') || request('id_Sertifikat'))
                    <a href="{{ route('sertifikat.penerima') }}" class="btn btn-sm btn-outline-secondary text-nowrap" title="Reset Pencarian">
                        Reset
                    </a>
                @endif
            </form>
        </div>

    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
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
                    <td>{{ $d->NomorSertifikat }}</td>
                    <td>{{ $d->NamaPenerima }}</td>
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
                    <td colspan="6" class="text-center text-muted">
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
                <button type="submit" class="btn btn-success">Simpan</button>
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