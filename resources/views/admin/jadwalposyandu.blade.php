@extends('admin.layout')

@section('content')
<div class="container mt-4">
    <h3 class="fw-bold">Daftar Jadwal Posyandu</h3>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Tanggal Kegiatan</th>
                <th>Waktu</th>
                <th>Lokasi</th>
                <th>Pelaksana</th>
                <th>Kegiatan 1</th>
                <th>Kegiatan 2</th>
                <th>Kegiatan 3</th>
                <th>Kegiatan 4</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jadwals as $jadwal)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($jadwal->tanggal_kegiatan)->format('d-m-Y') }}</td>
                    <td>{{ $jadwal->waktu }}</td>
                    <td>{{ $jadwal->lokasi }}</td>
                    <td>{{ $jadwal->pelaksana }}</td>
                    <td>{{ $jadwal->kegiatan_1 }}</td>
                    <td>{{ $jadwal->kegiatan_2 }}</td>
                    <td>{{ $jadwal->kegiatan_3 }}</td>
                    <td>{{ $jadwal->kegiatan_4 }}</td>
                    <td>
                       <a href="{{ route('admin.jadwalposyandu.edit', $jadwal->id) }}" class="btn btn-warning btn-sm mb-1">Edit</a>

                        <form action="{{ route('admin.jadwalposyandu.delete', $jadwal->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus jadwal ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Belum ada jadwal posyandu.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
