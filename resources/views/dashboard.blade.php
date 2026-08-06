@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-tachometer-alt mr-2 text-primary"></i>
            {{ $title }}
        </h1>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">

        @if (auth()->user()->jabatan === 'Admin')
            <!-- Total User -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Total User</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalUser }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-users fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Karyawan Sibuk -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-danger shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                    Karyawan (Punya Tugas)</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $karyawanSibuk }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-user-clock fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Karyawan Available -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Karyawan (Bebas Tugas)</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $karyawanFree }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-user-check fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Tugas -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Total Tugas Selesai</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $tugasSelesai }} / {{ $totalTugas }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-tasks fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Total Tugas Saya -->
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Total Tugas Saya</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalTugas }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-tasks fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tugas Belum Selesai -->
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    Dalam Proses / Revisi</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $tugasProses }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clock fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tugas Selesai -->
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Tugas Selesai</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $tugasSelesai }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>

    <!-- Data Tugas Terbaru -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-list mr-1"></i> Tugas Terbaru</h6>
            <a href="{{ route('tugas') }}" class="btn btn-sm btn-primary">Lihat Semua Tugas</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered" width="100%" cellspacing="0">
                    <thead class="bg-light">
                        <tr>
                            <th>Judul Tugas</th>
                            <th>Penanggung Jawab</th>
                            <th>Prioritas</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Status Deadline</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTugas as $item)
                            @php $alert = $item->deadlineAlert; @endphp
                            <tr>
                                <td>
                                    <a href="{{ route('tugasShow', $item->id) }}" class="font-weight-bold text-primary">
                                        {{ $item->judul }}
                                    </a>
                                </td>
                                <td>{{ $item->user->nama ?? '-' }}</td>
                                <td>
                                    @if($item->prioritas == 'Tinggi')
                                        <span class="badge badge-danger">Tinggi</span>
                                    @elseif($item->prioritas == 'Sedang')
                                        <span class="badge badge-warning">Sedang</span>
                                    @else
                                        <span class="badge badge-secondary">Rendah</span>
                                    @endif
                                </td>
                                <td>{{ $item->deadline ? $item->deadline->format('d M Y, H:i') : '-' }}</td>
                                <td>
                                    @if($item->status == 'Selesai')
                                        <span class="badge badge-success">Selesai</span>
                                    @elseif($item->status == 'Sedang Dikerjakan')
                                        <span class="badge badge-info">Sedang Dikerjakan</span>
                                    @elseif($item->status == 'Revisi')
                                        <span class="badge badge-warning">Revisi</span>
                                    @else
                                        <span class="badge badge-secondary">Belum Dikerjakan</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $alert['badge'] }}">
                                        <i class="{{ $alert['icon'] }} mr-1"></i>{{ $alert['label'] }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada data tugas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
