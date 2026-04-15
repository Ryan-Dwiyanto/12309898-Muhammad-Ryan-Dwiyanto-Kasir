@extends('layouts.app')
@section('title', 'User')
@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <small class="text-muted">Home / User</small>
                <h4 class="mb-0">User</h4>
            </div>
            <a href="{{ route('user.create') }}" class="btn btn-primary">
                Tambah User
            </a>
        </div>


        <!-- Table -->
        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
<tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span class="badge {{ $user->role == 'admin' ? 'bg-primary' : 'bg-success' }}">{{ ucfirst($user->role) }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('user.edit', $user) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form method="POST" action="{{ route('user.destroy', $user) }}" style="display: inline-block;" onsubmit="return confirm('Yakin hapus {{ $user->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada data user.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        </div>

    </div>
</div>

@endsection