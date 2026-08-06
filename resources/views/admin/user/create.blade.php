@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-user-plus mr-2"></i>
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
            <a href="{{ route('user') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            <form action="{{ route('userStore') }}" method="POST">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">
                            <span class="text-danger">*</span> Nama Lengkap:
                        </label>
                        <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required placeholder="Masukkan nama lengkap">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">
                            <span class="text-danger">*</span> Email:
                        </label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="nama@contoh.com">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12 mb-3">
                        <label class="form-label font-weight-bold">
                            <span class="text-danger">*</span> Jabatan / Role:
                        </label>
                        <select name="jabatan" class="form-control" required>
                            <option value="" disabled selected>-- Pilih Jabatan --</option>
                            <option value="Admin" {{ old('jabatan') == 'Admin' ? 'selected' : '' }}>Admin</option>
                            <option value="Karyawan" {{ old('jabatan') == 'Karyawan' ? 'selected' : '' }}>Karyawan</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">
                            <span class="text-danger">*</span> Password:
                        </label>
                        <input type="password" name="password" class="form-control" required placeholder="Minimal 8 karakter">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">
                            <span class="text-danger">*</span> Konfirmasi Password:
                        </label>
                        <input type="password" name="password_confirmation" class="form-control" required placeholder="Ketik ulang password">
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Simpan User
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
