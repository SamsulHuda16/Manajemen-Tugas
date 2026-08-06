@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-users mr-2"></i>
        {{ $title }}
    </h1>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
            <div class="mb-1">
                <a href="{{ route('userCreate') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus mr-1"></i> Tambah User Baru
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-primary text-white">
                        <tr class="text-center">
                            <th style="width: 50px;">No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Jabatan</th>
                            <th>Status Penugasan</th>
                            <th style="width: 120px;"><i class="fas fa-cog"></i> Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($user as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td><span class="font-weight-bold text-gray-800">{{ $item->nama }}</span></td>
                                <td class="text-center">
                                    <span class="badge badge-light text-dark border">
                                        <i class="fas fa-envelope mr-1 text-gray-400"></i>{{ $item->email }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if ($item->jabatan == "Admin")
                                        <span class="badge badge-dark"><i class="fas fa-user-shield mr-1"></i>Admin</span>
                                    @else
                                        <span class="badge badge-info"><i class="fas fa-user mr-1"></i>Karyawan</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($item->jabatan == "Karyawan")
                                        @if (!$item->is_tugas)
                                            <span class="badge badge-success px-2 py-1"><i class="fas fa-check mr-1"></i>Bebas Tugas (Available)</span>
                                        @else
                                            <span class="badge badge-warning px-2 py-1"><i class="fas fa-spinner fa-spin mr-1"></i>Sedang Ada Tugas</span>
                                        @endif
                                    @else
                                        <span class="badge badge-secondary">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('userEdit', $item->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @if($item->id !== auth()->id())
                                        <form action="{{ route('userDestroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada data user.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
