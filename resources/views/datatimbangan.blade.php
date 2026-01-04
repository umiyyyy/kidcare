@extends('layouts.app')

@section('title', 'Data Timbangan')

@section('content')

<!-- 🔍 Pencarian -->
<div class="mb-4">
    <input 
        type="text" 
        id="searchInput"
        placeholder="Cari nama anak..."
        class="w-full max-w-sm px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-sky-500 outline-none"
    >
</div>

<!-- WRAPPER TABLE -->
<div class="bg-white shadow-md rounded-xl p-5 border border-gray-200">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-center border border-gray-300" id="dataTable">
            <thead>
                <tr class="border-b">
                    <th class="px-3 py-2 border">Nama Anak</th>
                    <th class="px-3 py-2 border">Jenis Kelamin</th>
                    <th class="px-3 py-2 border">Usia</th>
                    <th class="px-3 py-2 border">Tanggal Lahir</th>
                    <th class="px-3 py-2 border">Tanggal Penimbangan</th>
                    <th class="px-3 py-2 border">BB (Kg)</th>
                    <th class="px-3 py-2 border">TB (Cm)</th>
                    <th class="px-3 py-2 border">BB Lahir</th>
                    <th class="px-3 py-2 border">TB Lahir</th>
                    <th class="px-3 py-2 border">LILA</th>
                    <th class="px-3 py-2 border">Lingkar Kepala</th>
                    <th class="px-3 py-2 border">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($datas as $item)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-2 py-2 border font-semibold name-col">{{ $item['nama_anak'] ?? '-' }}</td>
                        <td class="px-2 py-2 border">{{ $item['jenis_kelamin'] ?? '-' }}</td>
                        <td class="px-2 py-2 border">{{ $item['usia'] ?? '-' }}</td>
                        <td class="px-2 py-2 border">{{ $item['tanggal_lahir'] ?? '-' }}</td>
                        <td class="px-2 py-2 border">{{ $item['tanggal_timbang'] ?? '-' }}</td>
                        <td class="px-2 py-2 border">{{ $item['berat_badan'] ?? '-' }}</td>
                        <td class="px-2 py-2 border">{{ $item['tinggi_badan'] ?? '-' }}</td>
                        <td class="px-2 py-2 border">{{ $item['bb_lahir'] ?? '-' }}</td>
                        <td class="px-2 py-2 border">{{ $item['tb_lahir'] ?? '-' }}</td>
                        <td class="px-2 py-2 border">{{ $item['lingkar_lengan'] ?? '-' }}</td>
                        <td class="px-2 py-2 border">{{ $item['lingkar_kepala'] ?? '-' }}</td>

                        <td class="px-2 py-2 border">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('timbangan.edit', $item['id']) }}"
                                   class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-xs font-semibold">
                                    Edit
                                </a>

                                <form action="{{ route('timbangan.destroy', $item['id']) }}" method="POST" class="inline">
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
                @endforeach
            </tbody>

        </table>
    </div>
</div>

<!-- 🔎 SCRIPT PENCARIAN -->
<script>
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
