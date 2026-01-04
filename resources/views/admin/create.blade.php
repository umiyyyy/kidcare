@extends('admin.layout')

@section('content')
<div class="card shadow-sm p-4">
    <h4 class="fw-bold mb-3">Tambah Pengguna</h4>

    <form method="POST" action="{{ route('admin.store') }}">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Nama Pengguna</label>
            <input type="text" name="name" class="form-control" id="name" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" class="form-control" id="email" required>
        </div>

        <div class="mb-3">
            <label for="role" class="form-label">Role</label>
            <input type="text" name="role" class="form-control" id="role" required>
        </div>

        <!-- Tambahkan input untuk password -->
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" id="password" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
