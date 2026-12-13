@extends('layouts.app')
@section('page-title', 'Pengguna')
@section('breadcrumb', 'Pengguna')

@section('content')
{{--
    Tabel: users (id, name, email, password, created_at)
    Organisasi + role diambil dari tabel member (relasi $user->members).
--}}
<div class="konten-dalam">
<div class="kartu-tema">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <input type="text" class="form-control form-control-sm w-auto" style="min-width:220px;" placeholder="Cari nama / email...">
        <button class="btn btn-emas btn-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah Pengguna</button>
    </div>

    <div class="table-responsive">
        <table class="table tabel-tema table-hover align-middle">
            <thead>
                <tr><th>#</th><th>Nama</th><th>Email</th><th>Organisasi (Role)</th><th>Terdaftar</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                {{-- @foreach($users as $u)
                     $u->name | $u->email | @foreach($u->members as $m) $m->organization->Nama ($m->role) | $u->created_at --}}
                <tr>
                    <td class="fw-semibold" style="color:#1e2a3e;">1</td>
                    <td class="fw-semibold" style="color:#1e2a3e;">Admin</td>
                    <td>admin@amn.id</td>
                    <td><span class="badge badge-navy rounded-pill px-3 py-1">AMN (Owner)</span></td>
                    <td>19 Nov 2026</td>
                    <td>
                        <div class="d-flex gap-1 flex-wrap">
                            <button class="btn btn-sm btn-emas">Edit</button>
                            <button class="btn btn-sm btn-outline-emas">Reset Password</button>
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
</div>

<!-- Modal Tambah -->
<div class="modal fade modal-tema" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="#" method="POST" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title">Tambah Pengguna</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Nama</label><input type="text" name="name" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
                <hr style="border-color:#e5cf86;">
                <p class="text-muted small mb-2">Opsional: langsung masukkan ke organisasi (disimpan ke tabel member)</p>
                <div class="mb-3"><label class="form-label">Organisasi</label>
                    <select name="id_Organisasi" class="form-select"><option value="">- Tidak ada -</option><option value="1">AMN</option></select></div>
                <div class="mb-3"><label class="form-label">Role</label>
                    <select name="role" class="form-select"><option>Staff</option><option>Admin</option><option>Owner</option></select></div>
            </div>
            <div class="modal-footer"><button class="btn btn-emas px-4">Simpan</button></div>
        </form>
    </div>
</div>
@endsection