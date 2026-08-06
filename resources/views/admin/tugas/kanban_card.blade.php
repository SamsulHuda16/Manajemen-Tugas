@php $alert = $item->deadlineAlert; @endphp
<div class="card mb-2 shadow-sm border-left-{{ $item->prioritas == 'Tinggi' ? 'danger' : ($item->prioritas == 'Sedang' ? 'warning' : 'secondary') }}">
    <div class="card-body p-3">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <h6 class="font-weight-bold text-gray-900 mb-0" style="font-size: 0.95rem;">
                <a href="{{ route('tugasShow', $item->id) }}" class="text-primary text-decoration-none">
                    {{ $item->judul }}
                </a>
            </h6>
            @if($item->prioritas == 'Tinggi')
                <span class="badge badge-danger text-xs">Tinggi</span>
            @elseif($item->prioritas == 'Sedang')
                <span class="badge badge-warning text-xs">Sedang</span>
            @else
                <span class="badge badge-secondary text-xs">Rendah</span>
            @endif
        </div>

        @if($item->deskripsi)
            <p class="text-muted small mb-2 text-truncate" style="max-width: 230px;" title="{{ $item->deskripsi }}">
                {{ $item->deskripsi }}
            </p>
        @endif

        <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top">
            <span class="small font-weight-bold text-gray-700">
                <i class="fas fa-user-circle mr-1 text-primary"></i>{{ $item->user->nama ?? '-' }}
            </span>
            <a href="{{ route('tugasShow', $item->id) }}" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.75rem;">
                Detail <i class="fas fa-chevron-right ml-1"></i>
            </a>
        </div>

        <div class="mt-2">
            <span class="badge {{ $alert['badge'] }} w-100 py-1" style="font-size: 0.7rem;">
                <i class="{{ $alert['icon'] }} mr-1"></i>{{ $alert['label'] }}
            </span>
        </div>
    </div>
</div>
