@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-tasks mr-2"></i>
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
            <div class="mb-2">
                @if(auth()->user()->jabatan === 'Admin')
                    <a href="{{ route('tugasCreate') }}" class="btn btn-primary btn-sm mr-2">
                        <i class="fas fa-plus mr-1"></i> Buat Tugas Baru
                    </a>
                @endif
                <a href="{{ route('tugasKanban') }}" class="btn btn-info btn-sm">
                    <i class="fas fa-columns mr-1"></i> Tampilan Kanban
                </a>
            </div>

            <div>
                <a href="{{ route('tugasExportExcel', request()->all()) }}" class="btn btn-success btn-sm">
                    <i class="fas fa-file-excel mr-1"></i> Export Excel (CSV)
                </a>
                <a href="{{ route('tugasExportPdf', request()->all()) }}" target="_blank" class="btn btn-danger btn-sm">
                    <i class="fas fa-file-pdf mr-1"></i> Export PDF / Cetak
                </a>
            </div>
        </div>

        <div class="card-body">
            <!-- Filter & Search Section -->
            <form method="GET" action="{{ route('tugas') }}" class="mb-4 bg-light p-3 rounded border">
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <label class="form-label font-weight-bold text-xs">Cari Judul:</label>
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Nama tugas..." value="{{ request('search') }}">
                    </div>

                    @if(auth()->user()->jabatan === 'Admin')
                        <div class="col-md-3 mb-2">
                            <label class="form-label font-weight-bold text-xs">Filter Karyawan:</label>
                            <select name="user_id" class="form-control form-control-sm">
                                <option value="">-- Semua Karyawan --</option>
                                @foreach($karyawanList as $k)
                                    <option value="{{ $k->id }}" {{ request('user_id') == $k->id ? 'selected' : '' }}>
                                        {{ $k->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="col-md-2 mb-2">
                        <label class="form-label font-weight-bold text-xs">Filter Status:</label>
                        <select name="status" class="form-control form-control-sm">
                            <option value="">-- Semua Status --</option>
                            <option value="Belum Dikerjakan" {{ request('status') == 'Belum Dikerjakan' ? 'selected' : '' }}>Belum Dikerjakan</option>
                            <option value="Sedang Dikerjakan" {{ request('status') == 'Sedang Dikerjakan' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                            <option value="Revisi" {{ request('status') == 'Revisi' ? 'selected' : '' }}>Revisi</option>
                            <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>

                    <div class="col-md-2 mb-2">
                        <label class="form-label font-weight-bold text-xs">Filter Prioritas:</label>
                        <select name="prioritas" class="form-control form-control-sm">
                            <option value="">-- Semua --</option>
                            <option value="Tinggi" {{ request('prioritas') == 'Tinggi' ? 'selected' : '' }}>Tinggi</option>
                            <option value="Sedang" {{ request('prioritas') == 'Sedang' ? 'selected' : '' }}>Sedang</option>
                            <option value="Rendah" {{ request('prioritas') == 'Rendah' ? 'selected' : '' }}>Rendah</option>
                        </select>
                    </div>

                    <div class="col-md-2 mb-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary btn-sm mr-2 w-100">
                            <i class="fas fa-search mr-1"></i> Filter
                        </button>
                        <a href="{{ route('tugas') }}" class="btn btn-secondary btn-sm" title="Reset Filter">
                            <i class="fas fa-undo"></i>
                        </a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-primary text-white">
                        <tr class="text-center">
                            <th style="width: 40px;">No</th>
                            <th>Judul Tugas</th>
                            <th>Penanggung Jawab</th>
                            <th>Prioritas</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Deadline Alert</th>
                            <th style="width: 140px;"><i class="fas fa-cog"></i> Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tugas as $item)
                            @php $alert = $item->deadlineAlert; @endphp
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>
                                    <a href="{{ route('tugasShow', $item->id) }}" class="font-weight-bold text-primary">
                                        {{ $item->judul }}
                                    </a>
                                </td>
                                <td>{{ $item->user->nama ?? '-' }}</td>
                                <td class="text-center">
                                    @if($item->prioritas == 'Tinggi')
                                        <span class="badge badge-danger">Tinggi</span>
                                    @elseif($item->prioritas == 'Sedang')
                                        <span class="badge badge-warning">Sedang</span>
                                    @else
                                        <span class="badge badge-secondary">Rendah</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-light border">
                                        <i class="fas fa-calendar-alt mr-1"></i>{{ $item->deadline ? $item->deadline->format('d-m-Y H:i') : '-' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if($item->status == 'Selesai')
                                        <span class="badge badge-success px-2 py-1">Selesai</span>
                                    @elseif($item->status == 'Sedang Dikerjakan')
                                        <span class="badge badge-info px-2 py-1">Sedang Dikerjakan</span>
                                    @elseif($item->status == 'Revisi')
                                        <span class="badge badge-warning px-2 py-1">Revisi</span>
                                    @else
                                        <span class="badge badge-secondary px-2 py-1">Belum Dikerjakan</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ $alert['badge'] }} px-2 py-1">
                                        <i class="{{ $alert['icon'] }} mr-1"></i>{{ $alert['label'] }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('tugasShow', $item->id) }}" class="btn btn-info btn-sm" title="Detail & Diskusi">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if(auth()->user()->jabatan === 'Admin')
                                        <a href="{{ route('tugasEdit', $item->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('tugasDestroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tugas ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-2x mb-2 d-block text-gray-300"></i> Tidak ada data tugas ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
