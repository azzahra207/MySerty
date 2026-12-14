@extends('layouts.app')
@section('page-title', 'Pengguna')
@section('breadcrumb', 'Pengguna')

@section('content')
@php
    // Ambil user, eager load memberships (relasi di model User)
    $users = \App\Models\User::where('email', '!=', config('mail.from.address'))
        ->with('memberships')
        ->orderBy('name')
        ->get();

    // Ambil semua organisasi sekali saja (hindari query di dalam loop)
    $organizations = \App\Models\Organization::orderBy('Nama')->get()->keyBy('id');
@endphp

<div class="konten-dalam">
<div class="kartu-tema">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <input type="text" id="searchInput" class="form-control form-control-sm w-auto"
               style="min-width:220px;" placeholder="Cari nama / email...">
    </div>

    <div class="table-responsive">
        <table class="table tabel-tema table-hover align-middle" id="tabelPengguna">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Organisasi (Role)</th>
                    <th>Terdaftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                    @php $no = $loop->iteration; @endphp

                    @if($u->memberships->isEmpty())
                        <tr>
                            <td class="fw-semibold">{{ $no }}</td>
                            <td class="fw-semibold">{{ $u->name }}</td>
                            <td>{{ $u->email }}</td>
                            <td><span class="badge bg-secondary rounded-pill px-3 py-1">- Tidak ada organisasi -</span></td>
                            <td>{{ $u->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="d-flex gap-1 flex-wrap">
                                    <button class="btn btn-sm btn-emas">Edit</button>
                                    {{-- <button class="btn btn-sm btn-outline-emas">Reset Password</button> --}}
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    @else
                        @foreach($u->memberships as $m)
                            @php
                                // Ambil org dari collection yang sudah di-keyBy (tanpa query baru)
                                $org = $organizations->get($m->id_Organisasi);
                            @endphp
                            <tr>
                                <td class="fw-semibold">{{ $no }}</td>
                                <td class="fw-semibold">{{ $u->name }}</td>
                                <td>{{ $u->email }}</td>
                                <td>
                                    @if($org)
                                        <span class="badge badge-navy rounded-pill px-3 py-1">
                                            {{ $org->Nama }} ({{ $m->role }})
                                        </span>
                                    @else
                                        <span class="badge bg-secondary rounded-pill px-3 py-1">-</span>
                                    @endif
                                </td>
                                <td>{{ $u->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <div class="d-flex gap-1 flex-wrap">
                                        <button class="btn btn-sm btn-emas">Edit</button>
                                        {{-- <button class="btn btn-sm btn-outline-emas">Reset Password</button> --}}
                                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-3">Belum ada pengguna.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</div>

@push('scripts')
<script>
    document.getElementById('searchInput').addEventListener('keyup', function () {
        const q = this.value.toLowerCase();
        document.querySelectorAll('#tabelPengguna tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });
</script>
@endpush
@endsection