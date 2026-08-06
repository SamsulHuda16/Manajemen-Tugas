@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-file-alt mr-2 text-primary"></i>
        {{ $title }}: {{ $tugas->judul }}
    </h1>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <!-- Kolom Kiri: Detail Utama & Update Status/Upload -->
        <div class="col-lg-7 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <a href="{{ route('tugas') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar
                    </a>
                    @if(auth()->user()->jabatan === 'Admin')
                        <a href="{{ route('tugasEdit', $tugas->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit mr-1"></i> Edit Tugas
                        </a>
                    @endif
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <h4 class="font-weight-bold text-gray-900 mb-0 mr-3">{{ $tugas->judul }}</h4>
                        @php $alert = $tugas->deadlineAlert; @endphp
                        <span class="badge {{ $alert['badge'] }} px-2 py-1">
                            <i class="{{ $alert['icon'] }} mr-1"></i>{{ $alert['label'] }}
                        </span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-borderless table-sm">
                            <tr>
                                <th style="width: 180px;" class="text-gray-600">Penanggung Jawab:</th>
                                <td class="font-weight-bold text-gray-800">
                                    <i class="fas fa-user-circle mr-1 text-primary"></i>{{ $tugas->user->nama ?? '-' }}
                                    <span class="badge badge-info ml-1">{{ $tugas->user->jabatan ?? '' }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th class="text-gray-600">Status Pengerjaan:</th>
                                <td>
                                    @if($tugas->status == 'Selesai')
                                        <span class="badge badge-success px-2 py-1">Selesai</span>
                                    @elseif($tugas->status == 'Sedang Dikerjakan')
                                        <span class="badge badge-info px-2 py-1">Sedang Dikerjakan</span>
                                    @elseif($tugas->status == 'Revisi')
                                        <span class="badge badge-warning px-2 py-1">Revisi</span>
                                    @else
                                        <span class="badge badge-secondary px-2 py-1">Belum Dikerjakan</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="text-gray-600">Tingkat Prioritas:</th>
                                <td>
                                    @if($tugas->prioritas == 'Tinggi')
                                        <span class="badge badge-danger">Tinggi</span>
                                    @elseif($tugas->prioritas == 'Sedang')
                                        <span class="badge badge-warning">Sedang</span>
                                    @else
                                        <span class="badge badge-secondary">Rendah</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="text-gray-600">Tanggal Mulai:</th>
                                <td>{{ $tugas->tgl_mulai ? $tugas->tgl_mulai->format('d M Y, H:i') : '-' }}</td>
                            </tr>
                            <tr>
                                <th class="text-gray-600">Batas Deadline:</th>
                                <td><strong class="text-danger">{{ $tugas->deadline ? $tugas->deadline->format('d M Y, H:i') : '-' }}</strong></td>
                            </tr>
                        </table>
                    </div>

                    <hr>

                    <h6 class="font-weight-bold text-gray-800">Deskripsi & Instruksi:</h6>
                    <div class="bg-light p-3 rounded text-gray-800 border mb-4" style="white-space: pre-line;">
                        {{ $tugas->deskripsi ?? 'Tidak ada rincian deskripsi.' }}
                    </div>

                    @if($tugas->lampiran)
                        <div class="alert alert-info border-left-info shadow-sm">
                            <h6 class="font-weight-bold"><i class="fas fa-paperclip mr-1"></i> Bukti Lampiran File:</h6>
                            <p class="mb-2 text-xs">File berhasil diunggah:</p>
                            <a href="{{ asset($tugas->lampiran) }}" target="_blank" class="btn btn-sm btn-light border text-primary">
                                <i class="fas fa-download mr-1"></i> Unduh / Lihat File Lampiran
                            </a>
                        </div>
                    @endif

                    @if($tugas->catatan_karyawan)
                        <div class="mb-3">
                            <h6 class="font-weight-bold text-gray-800">Catatan Karyawan:</h6>
                            <div class="p-2 bg-white border rounded text-sm">{{ $tugas->catatan_karyawan }}</div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Form Update Status & Upload Lampiran -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-primary text-white">
                    <h6 class="m-0 font-weight-bold"><i class="fas fa-upload mr-1"></i> Update Status & Upload Bukti Pengerjaan</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('tugasUpdateStatus', $tugas->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label class="font-weight-bold">Status Tugas Baru:</label>
                            <select name="status" class="form-control" required>
                                <option value="Belum Dikerjakan" {{ $tugas->status == 'Belum Dikerjakan' ? 'selected' : '' }}>Belum Dikerjakan</option>
                                <option value="Sedang Dikerjakan" {{ $tugas->status == 'Sedang Dikerjakan' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                                <option value="Selesai" {{ $tugas->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                @if(auth()->user()->jabatan === 'Admin')
                                    <option value="Revisi" {{ $tugas->status == 'Revisi' ? 'selected' : '' }}>Revisi (Minta Perbaikan)</option>
                                @endif
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Upload Lampiran / Bukti Pengerjaan (Gambar, PDF, ZIP):</label>
                            <input type="file" name="lampiran" class="form-control-file border p-1 rounded w-100">
                            <small class="form-text text-muted">Format: JPG, PNG, PDF, ZIP, RAR, DOC. Maksimal 10 MB.</small>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Catatan Pengerjaan / Keterangan Tambahan:</label>
                            <textarea name="catatan_karyawan" class="form-control" rows="3" placeholder="Tuliskan pesan penjelasan atau kemajuan pengerjaan...">{{ old('catatan_karyawan', $tugas->catatan_karyawan) }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-save mr-1"></i> Simpan Pembaharuan Status
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Timeline Diskusi & Catatan Komentar/Revisi -->
        <div class="col-lg-5 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-dark text-white d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold"><i class="fas fa-comments mr-1"></i> Diskusi & Catatan Revisi</h6>
                    <span class="badge badge-light">{{ $tugas->komentar->count() }} Komentar</span>
                </div>
                <div class="card-body">
                    <!-- Form Tambah Komentar -->
                    <form action="{{ route('tugasStoreKomentar', $tugas->id) }}" method="POST" class="mb-4">
                        @csrf
                        <div class="form-group mb-2">
                            <textarea name="komentar" class="form-control" rows="3" placeholder="Tuliskan komentar atau respon di sini..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-sm btn-dark float-right">
                            <i class="fas fa-paper-plane mr-1"></i> Kirim Komentar
                        </button>
                        <div class="clearfix"></div>
                    </form>

                    <hr>

                    <!-- Daftar Komentar Timeline -->
                    <div class="timeline" style="max-height: 450px; overflow-y: auto;">
                        @forelse($tugas->komentar as $k)
                            <div class="media mb-3 p-3 bg-light rounded border">
                                <div class="media-body">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h6 class="mt-0 mb-0 font-weight-bold text-gray-900">
                                            {{ $k->user->nama ?? 'User' }}
                                            @if($k->user->jabatan === 'Admin')
                                                <span class="badge badge-dark">Admin</span>
                                            @else
                                                <span class="badge badge-info">Karyawan</span>
                                            @endif
                                        </h6>
                                        <small class="text-muted"><i class="fas fa-clock mr-1"></i>{{ $k->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-0 text-gray-800 text-sm" style="white-space: pre-line;">{{ $k->komentar }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-comment-slash fa-2x mb-2 d-block text-gray-300"></i>
                                Belum ada diskusi atau komentar pada tugas ini.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
