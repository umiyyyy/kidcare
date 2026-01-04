@extends('admin.layout')

@section('content')

<div class="card shadow-sm p-4">

    <div class="section-header">
        <h4 class="fw-bold mb-3">Kelola Timbangan Anak</h4>
    </div>

    <!-- Menampilkan Notifikasi jika ada error atau success -->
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

    <!-- Tabel Timbangan -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nama Anak</th>
                    <th>Berat Badan (kg)</th>
                    <th>Lingkar Lengan (cm)</th>
                    <th>Lingkar Kepala (cm)</th>
                    <th>Jenis Kelamin</th>
                    <th>Tinggi Badan (cm)</th> <!-- Kolom Baru -->
                    <th>Tanggal Lahir</th>
                    <th>Tanggal Timbangan</th>
                    <th>Catatan</th>
                    <th>Aksi</th> <!-- Kolom Aksi untuk Edit dan Hapus -->
                </tr>
            </thead>
            <tbody>
                @forelse($timbangan as $item)
                    <tr>
                        <td>{{ $item['id'] }}</td>
                        <td>{{ $item['nama_anak'] }}</td>
                        <td>{{ $item['berat_badan'] }} kg</td>
                        <td>{{ $item['lingkar_lengan'] }} cm</td>
                        <td>{{ $item['lingkar_kepala'] }} cm</td>
                        <td>{{ $item['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                        <td>{{ $item['tinggi_badan'] }} cm</td> <!-- Menambahkan Tinggi Badan -->
                        <td>{{ \Carbon\Carbon::parse($item['tanggal_lahir'])->format('d-m-Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($item['tanggal_timbang'])->format('d-m-Y') }}</td>
                        <td>{{ $item['catatan'] ?? 'Tidak ada' }}</td>
                        <td>
                            <!-- Edit dan Hapus -->
                            <a href="{{ route('admin.timbanganedit', $item['id']) }}" class="btn btn-sm btn-primary" data-toggle="tooltip" title="Edit Data">
    Edit
</a>


                            <!-- Form untuk Hapus -->
                            <form action="{{ route('admin.timbangan.destroy', $item['id']) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-danger"
        onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"
        data-toggle="tooltip" title="Hapus Data">
        Hapus
    </button>
</form>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="text-center">Tidak ada data timbangan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

   

</div>

@endsection

@section('scripts')
    <script>
        // Initialize tooltip
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
@endsection
