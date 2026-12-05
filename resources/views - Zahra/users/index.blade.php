@extends('layouts.app')
@section('page-title', 'Pengguna')
@section('breadcrumb', 'Pengguna')

@section('content')
{{--
    Tabel: users (id, name, email, password, created_at)
    Organisasi + role diambil dari tabel member (relasi $user->members).
--}}
<div class="card">
    <div class="d-flex justify-content-between mb-3">
        <input type="text" class="form-control w-auto" placeholder="Cari nama / email...">
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah Pengguna</button>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr><th>#</th><th>Nama</th><th>Email</th><th>Organisasi (Role)</th><th>Terdaftar</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                {{-- @foreach($users as $u)
                     $u->name | $u->email | @foreach($u->members as $m) $m->organization->Nama ($m->role) | $u->created_at --}}
                <tr>
                    <td>1</td><td>Admin</td><td>admin@amn.id</td>
                    <td><span class="badge bg-success">AMN (Owner)</span></td>
                    <td>19 Nov 2026</td>
                    <td>
                        <button class="btn btn-sm btn-warning">Edit</button>
                        <button class="btn btn-sm btn-secondary">Reset Password</button>
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <form action="#" method="POST" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title">Tambah Pengguna</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Nama</label><input type="text" name="name" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
                <hr>
                <p class="text-muted small mb-2">Opsional: langsung masukkan ke organisasi (disimpan ke tabel member)</p>
                <div class="mb-3"><label class="form-label">Organisasi</label>
                    <select name="id_Organisasi" class="form-select"><option value="">- Tidak ada -</option><option value="1">AMN</option></select></div>
                <div class="mb-3"><label class="form-label">Role</label>
                    <select name="role" class="form-select"><option>Staff</option><option>Admin</option><option>Owner</option></select></div>
            </div>
            <div class="modal-footer"><button class="btn btn-success">Simpan</button></div>
        </form>
    </div>
</div>
@endsection