@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-columns mr-2 text-primary"></i>
            {{ $title }}
        </h1>
        <div>
            <a href="{{ route('tugas') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-list mr-1"></i> Tampilan Tabel
            </a>
            @if(auth()->user()->jabatan === 'Admin')
                <a href="{{ route('tugasCreate') }}" class="btn btn-primary btn-sm ml-1">
                    <i class="fas fa-plus mr-1"></i> Buat Tugas Baru
                </a>
            @endif
        </div>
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
        <!-- Column 1: Belum Dikerjakan -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card bg-light shadow-sm">
                <div class="card-header bg-secondary text-white font-weight-bold d-flex justify-content-between align-items-center py-2">
                    <span><i class="fas fa-pause-circle mr-1"></i> Belum Dikerjakan</span>
                    <span class="badge badge-light text-dark">{{ $kanban['Belum Dikerjakan']->count() }}</span>
                </div>
                <div class="card-body p-2" style="min-height: 500px; max-height: 700px; overflow-y: auto;">
                    @forelse($kanban['Belum Dikerjakan'] as $item)
                        @include('admin.tugas.kanban_card', ['item' => $item])
                    @empty
                        <div class="text-center text-muted py-4 small">Kosong</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Column 2: Sedang Dikerjakan -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card bg-light shadow-sm">
                <div class="card-header bg-info text-white font-weight-bold d-flex justify-content-between align-items-center py-2">
                    <span><i class="fas fa-spinner fa-spin mr-1"></i> Sedang Dikerjakan</span>
                    <span class="badge badge-light text-dark">{{ $kanban['Sedang Dikerjakan']->count() }}</span>
                </div>
                <div class="card-body p-2" style="min-height: 500px; max-height: 700px; overflow-y: auto;">
                    @forelse($kanban['Sedang Dikerjakan'] as $item)
                        @include('admin.tugas.kanban_card', ['item' => $item])
                    @empty
                        <div class="text-center text-muted py-4 small">Kosong</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Column 3: Revisi -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card bg-light shadow-sm">
                <div class="card-header bg-warning text-dark font-weight-bold d-flex justify-content-between align-items-center py-2">
                    <span><i class="fas fa-exclamation-triangle mr-1"></i> Revisi</span>
                    <span class="badge badge-dark">{{ $kanban['Revisi']->count() }}</span>
                </div>
                <div class="card-body p-2" style="min-height: 500px; max-height: 700px; overflow-y: auto;">
                    @forelse($kanban['Revisi'] as $item)
                        @include('admin.tugas.kanban_card', ['item' => $item])
                    @empty
                        <div class="text-center text-muted py-4 small">Kosong</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Column 4: Selesai -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card bg-light shadow-sm">
                <div class="card-header bg-success text-white font-weight-bold d-flex justify-content-between align-items-center py-2">
                    <span><i class="fas fa-check-circle mr-1"></i> Selesai</span>
                    <span class="badge badge-light text-dark">{{ $kanban['Selesai']->count() }}</span>
                </div>
                <div class="card-body p-2" style="min-height: 500px; max-height: 700px; overflow-y: auto;">
                    @forelse($kanban['Selesai'] as $item)
                        @include('admin.tugas.kanban_card', ['item' => $item])
                    @empty
                        <div class="text-center text-muted py-4 small">Kosong</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
