@extends('admin.layout') <!-- Layout utama -->

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Kelola Anak Balita</h2>

    <!-- Notifikasi -->
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tombol Tambah Anak -->
    <div class="mb-3">
        <a href="{{ route('admin.anak.create') }}" class="btn btn-success">
            Tambah Anak
        </a>
    </div>

    <!-- Tabel Data Anak -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>Nama Anak</th>
                    <th>Tanggal Lahir</th>
                    <th>Jenis Kelamin</th>
                    <th>Berat Badan (kg)</th>
                    <th>Tinggi Badan (cm)</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($anaks as $index => $anak)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $anak['nama_anak'] ?? '-' }}</td>
                        <td>{{ isset($anak['tanggal_lahir']) ? \Carbon\Carbon::parse($anak['tanggal_lahir'])->format('d-m-Y') : '-' }}</td>
                        <td>{{ ($anak['jenis_kelamin'] ?? '') == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                        <td>{{ $anak['berat_badan'] ?? '-' }}</td>
                        <td>{{ $anak['tinggi_badan'] ?? '-' }}</td>
                        <td>
                            <!-- Tombol Edit -->
                            <a href="{{ route('admin.anak.edit', $anak['id']) }}" class="btn btn-primary btn-sm">
                                Edit
                            </a>

                            <!-- Form Hapus -->
                            <form action="{{ route('admin.anak.destroy', $anak['id']) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"
                                        data-toggle="tooltip" title="Hapus Data">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada data anak.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('[data-toggle="tooltip"]').tooltip(); // Bootstrap tooltip
    });
</script>
@endsection
