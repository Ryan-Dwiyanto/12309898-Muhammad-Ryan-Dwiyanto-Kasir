@extends('layouts.app')
@section('title', 'Tambah user')
@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">

        <!-- Header -->
        <div class="mb-4">
            <h4 class="mb-0">Tambah User</h4>
            <small class="text-muted">Buat user baru</small>
        </div>


            <form method="POST" action="{{ route('user.store') }}">
                @csrf
                <!-- Nama -->
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" placeholder="Nama user">
                    @error('name')
                        <div class="invalid-feedback">Nama Tidak Boleh Kosong</div>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="email@gmail.com">
                    @error('email')
                        <div class="invalid-feedback">Email Tidak Boleh Kosong</div>
                    @enderror
                </div>

                <!-- Role -->
                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select class="form-select @error('role') is-invalid @enderror" name="role">
                        <option value="" {{ old('role') == '' ? 'selected' : '' }} disabled hidden>-- Pilih Role --</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="kasir" {{ old('role') == 'kasir' ? 'selected' : '' }}>Kasir</option>
                    </select>
                    @error('role')
                        <div class="invalid-feedback">Wajib Pilih Role</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" name="password">
                </div>

                <!-- Konfirmasi Password -->
                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" class="form-control" name="password_confirmation">
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('user.index') }}" class="btn btn-secondary">Kembali</a>

                    <button type="submit" class="btn btn-primary">
                        Simpan User
                    </button>
                </div>
            </form>
    </div>
</div>

@endsection