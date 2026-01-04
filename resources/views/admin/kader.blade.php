@extends('admin.layout')

@section('content')
<div class="card shadow-sm p-4">
    <h4 class="fw-bold mb-3">Data Kader Posyandu</h4>

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama Kader</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            {{-- Looping untuk menampilkan data kader --}}
            @foreach($kaders as $index => $kader)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $kader->name }}</td>
                    <td>{{ $kader->email }}</td>
                    <td>{{ $kader->role }}</td>
                    <td>
                        <a href="{{ route('admin.kader.edit', $kader->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.kader.delete', $kader->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus kader ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
