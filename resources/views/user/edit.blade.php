@extends('layouts.app')
@section('title', 'Edit user')
@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <!-- Header -->
        <div class="mb-4">
            <h4 class="mb-0">Edit User</h4>
            <small class="text-muted">Ubah data user</small>
        </div>

            <form method="POST" action="{{ route('user.update', $user) }}">
                @csrf
                @method('PUT')
                <!-- Nama -->
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" class="form-control" name="name" value="{{ old('name', $user->name) }}" required>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" value="{{ old('email', $user->email) }}" required>
                </div>

                <!-- Role -->
                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select class="form-select" name="role" required>
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="kasir" {{ old('role', $user->role) == 'kasir' ? 'selected' : '' }}>Kasir</option>
                    </select>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label class="form-label">Password (Opsional)</label>
                    <input type="password" class="form-control" name="password">
                    <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
                </div>

                <!-- Konfirmasi Password -->
                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password (Opsional)</label>
                    <input type="password" class="form-control" name="password_confirmation">
                    <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('user.index') }}" class="btn btn-secondary">Kembali</a>

                    <button type="submit" class="btn btn-primary">
                        Update User
                    </button>
                </div>
            </form>

    </div>
</div>
@endsection