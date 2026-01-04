@extends('layouts.app')

@section('title', 'Kelola Data Anak')

@section('content')
<div class="w-full min-h-screen p-6 bg-gray-100">
    <!-- Header + Pencarian -->
    <div class="flex flex-col md:flex-row items-center justify-between mb-4 gap-2">
        <!-- Input Pencarian -->
        <input type="text" id="searchInput" placeholder="Cari nama anak..."
            class="w-full md:w-1/3 px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-sky-500 outline-none">

        <!-- Tombol Tambah Anak -->
        <a href="{{ route('anak.create') }}" 
           class="px-5 py-2 bg-blue-500 text-white rounded-lg font-medium hover:bg-blue-600 shadow">
            Tambah Anak
        </a>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto bg-white shadow-md rounded-xl p-4 border border-gray-200 w-full">
        <table class="w-full text-sm text-center border border-gray-300" id="dataTable">
            <thead class="bg-sky-700 text-white">
                <tr>
                    <th class="px-3 py-2 border">Foto</th>
                    <th class="px-3 py-2 border">Nama Anak</th>
                    <th class="px-3 py-2 border">Jenis Kelamin</th>
                    <th class="px-3 py-2 border">Tanggal Lahir</th>
                    <th class="px-3 py-2 border">Usia</th>
                    <th class="px-3 py-2 border">Berat Badan (kg)</th>
                    <th class="px-3 py-2 border">Tinggi Badan (cm)</th>
                    <th class="px-3 py-2 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($dataAnak as $item)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-2 py-2 border">
                        @if($item->foto)
                            <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto Anak" class="w-12 h-12 object-cover mx-auto rounded-full">
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-2 py-2 border font-semibold name-col">{{ $item->nama_anak }}</td>
                    <td class="px-2 py-2 border">{{ $item->jenis_kelamin }}</td>
                    <td class="px-2 py-2 border">{{ \Carbon\Carbon::parse($item->tanggal_lahir)->format('d-m-Y') }}</td>
                    <td class="px-2 py-2 border">{{ $item->usia }} tahun</td>
                    <td class="px-2 py-2 border">{{ $item->berat_badan }}</td>
                    <td class="px-2 py-2 border">{{ $item->tinggi_badan }}</td>
                    <td class="px-2 py-2 border">
                        <div class="flex justify-center gap-2">
                            <a href="{{ route('editanak', $item->id) }}"
                               class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-xs font-semibold">
                               Edit
                            </a>

                            <form action="{{ route('anak.destroy', $item->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs font-semibold"
                                        onclick="return confirm('Hapus data ini?')">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-4">Tidak ada data anak.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
// Filter table by name
const searchInput = document.getElementById('searchInput');
const rows = document.querySelectorAll('#dataTable tbody tr');

searchInput.addEventListener('keyup', function() {
    const keyword = this.value.toLowerCase();
    rows.forEach(row => {
        const name = row.querySelector('.name-col').textContent.toLowerCase();
        row.style.display = name.includes(keyword) ? '' : 'none';
    });
});
</script>
@endsection
