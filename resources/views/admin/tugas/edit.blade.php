@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-edit mr-2"></i>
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
            <form action="{{ route('tugasUpdate', $tugas->id) }}" method="POST">
                @csrf

                <div class="row mb-3">
                    <div class="col-md-8 mb-3">
                        <label class="form-label font-weight-bold">
                            <span class="text-danger">*</span> Judul Tugas:
                        </label>
                        <input type="text" name="judul" class="form-control" value="{{ old('judul', $tugas->judul) }}" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label font-weight-bold">
                            <span class="text-danger">*</span> Penanggung Jawab (Karyawan):
                        </label>
                        <select name="user_id" class="form-control" required>
                            @foreach($karyawanList as $k)
                                <option value="{{ $k->id }}" {{ old('user_id', $tugas->user_id) == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3 mb-3">
                        <label class="form-label font-weight-bold">
                            <span class="text-danger">*</span> Tanggal Mulai:
                        </label>
                        <input type="datetime-local" name="tgl_mulai" class="form-control" value="{{ old('tgl_mulai', $tugas->tgl_mulai ? $tugas->tgl_mulai->format('Y-m-d\TH:i') : '') }}" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label font-weight-bold">
                            <span class="text-danger">*</span> Deadline:
                        </label>
                        <input type="datetime-local" name="deadline" class="form-control" value="{{ old('deadline', $tugas->deadline ? $tugas->deadline->format('Y-m-d\TH:i') : '') }}" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label font-weight-bold">
                            <span class="text-danger">*</span> Prioritas:
                        </label>
                        <select name="prioritas" class="form-control" required>
                            <option value="Tinggi" {{ old('prioritas', $tugas->prioritas) == 'Tinggi' ? 'selected' : '' }}>Tinggi</option>
                            <option value="Sedang" {{ old('prioritas', $tugas->prioritas) == 'Sedang' ? 'selected' : '' }}>Sedang</option>
                            <option value="Rendah" {{ old('prioritas', $tugas->prioritas) == 'Rendah' ? 'selected' : '' }}>Rendah</option>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label font-weight-bold">
                            <span class="text-danger">*</span> Status Pengerjaan:
                        </label>
                        <select name="status" class="form-control" required>
                            <option value="Belum Dikerjakan" {{ old('status', $tugas->status) == 'Belum Dikerjakan' ? 'selected' : '' }}>Belum Dikerjakan</option>
                            <option value="Sedang Dikerjakan" {{ old('status', $tugas->status) == 'Sedang Dikerjakan' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                            <option value="Revisi" {{ old('status', $tugas->status) == 'Revisi' ? 'selected' : '' }}>Revisi</option>
                            <option value="Selesai" {{ old('status', $tugas->status) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12 mb-3">
                        <label class="form-label font-weight-bold">Deskripsi / Rincian Instruksi Tugas:</label>
                        <textarea name="deskripsi" class="form-control" rows="5">{{ old('deskripsi', $tugas->deskripsi) }}</textarea>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save mr-1"></i> Update Data Tugas
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
