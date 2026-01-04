@extends('admin.layout')

@section('content')
<div class="card shadow-sm p-4">
    <h4 class="fw-bold mb-3">Data Pengguna</h4>

    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama Pengguna</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            {{-- Cek apakah $users ada dan tidak kosong --}}
            @if(!empty($users))
                @foreach($users as $index => $user)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $user['name'] ?? '-' }}</td>
                        <td>{{ $user['email'] ?? '-' }}</td>
                        <td>{{ $user['role'] ?? '-' }}</td>
                        <td>
                            <a href="{{ route('admin.edit', $user['id']) }}" class="btn btn-sm btn-primary">Edit</a>
                            
                            <!-- Form untuk menghapus pengguna -->
                            <form action="{{ route('admin.delete', $user['id']) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE') <!-- Menggunakan method DELETE -->
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus pengguna ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="5" class="text-center text-muted">
                        Belum ada data pengguna. Silakan tambahkan data.
                    </td>
                </tr>
            @endif
        </tbody>
    </table>

    <!-- Tombol Tambah Pengguna -->
    <div class="text-end">
        <a href="{{ route('admin.create') }}" class="btn btn-success">Tambah Pengguna</a>
    </div>
</div>
@endsection
