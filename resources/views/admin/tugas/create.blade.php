@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-plus-circle mr-2"></i>
        {{ $title }}
    </h1>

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

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <a href="{{ route('tugas') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            <form action="{{ route('tugasStore') }}" method="POST">
                @csrf

                <div class="row mb-3">
                    <div class="col-md-8 mb-3">
                        <label class="form-label font-weight-bold">
                            <span class="text-danger">*</span> Judul Tugas:
                        </label>
                        <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" placeholder="Masukkan judul tugas" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label font-weight-bold">
                            <span class="text-danger">*</span> Penanggung Jawab (Karyawan):
                        </label>
                        <select name="user_id" class="form-control" required>
                            <option value="" disabled selected>-- Pilih Karyawan --</option>
                            @foreach($karyawanList as $k)
                                <option value="{{ $k->id }}" {{ old('user_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama }} ({{ $k->is_tugas ? 'Sibuk' : 'Bebas Tugas' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 mb-3">
                        <label class="form-label font-weight-bold">
                            <span class="text-danger">*</span> Tanggal Mulai:
                        </label>
                        <input type="datetime-local" name="tgl_mulai" class="form-control" value="{{ old('tgl_mulai', date('Y-m-d\TH:i')) }}" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label font-weight-bold">
                            <span class="text-danger">*</span> Deadline (Batas Waktu):
                        </label>
                        <input type="datetime-local" name="deadline" class="form-control" value="{{ old('deadline') }}" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label font-weight-bold">
                            <span class="text-danger">*</span> Prioritas:
                        </label>
                        <select name="prioritas" class="form-control" required>
                            <option value="Sedang" {{ old('prioritas') == 'Sedang' ? 'selected' : '' }}>Sedang</option>
                            <option value="Tinggi" {{ old('prioritas') == 'Tinggi' ? 'selected' : '' }}>Tinggi</option>
                            <option value="Rendah" {{ old('prioritas') == 'Rendah' ? 'selected' : '' }}>Rendah</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12 mb-3">
                        <label class="form-label font-weight-bold">Deskripsi / Rincian Instruksi Tugas:</label>
                        <textarea name="deskripsi" class="form-control" rows="5" placeholder="Tuliskan petunjuk teknis atau kebutuhan pengerjaan tugas di sini...">{{ old('deskripsi') }}</textarea>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Simpan & Kirim Tugas
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
