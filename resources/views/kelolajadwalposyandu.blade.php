@extends('layouts.app')

@section('title', 'Kelola Jadwal Posyandu')

@section('content')

<!-- Flatpickr -->
<link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<style>
    .card-box {
        background: #fff;
        padding: 20px;
        border-radius: 14px;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
    }

    /* Card Kalender (diperkecil tingginya) */
    .card-calendar {
        background: #fff;
        padding: 20px;
        border-radius: 14px;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
        min-height: 360px; 
        display: flex;
        justify-content: center;
        align-items: flex-start;
    }

    /* Resize kalender */
    .flatpickr-calendar {
        transform: scale(1.00);
        transform-origin: top center;
    }

    .form-input {
        width: 100%;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 15px;
    }

    .flatpickr-disabled {
        pointer-events: none;
        opacity: 0.6;
    }

    /* Layout grid rapi */
    @media (min-width: 1024px) {
        .grid-custom {
            grid-template-columns: 330px 1fr; 
        }
    }
</style>

<div class="container mx-auto">

    @if(session('success'))
        <div class="p-4 mb-4 text-green-700 bg-green-100 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- GRID ATAS -->
    <div class="grid grid-cols-1 grid-custom gap-6">

        <!-- Kalender -->
        <div class="card-calendar">
            <input id="calendar" type="text" class="w-full" disabled>
        </div>

        <!-- Detail Jadwal -->
        <div class="card-box">

            <form id="jadwalForm" method="POST" action="{{ route('jadwal.store') }}">
                @csrf

                <div class="space-y-4">
                    <div>
                        <label class="font-medium text-gray-700">Tanggal Kegiatan</label>
                        <input id="dateInput" name="tanggal_kegiatan" type="text"
                               class="form-input"
                               value=""
                               disabled>
                    </div>

                    <div>
                        <label class="font-medium text-gray-700">Waktu</label>
                        <input type="text" name="waktu" class="form-input"
                               value="08.00 – 11.00 WIB" disabled>
                    </div>

                    <div>
                        <label class="font-medium text-gray-700">Lokasi</label>
                        <input type="text" name="lokasi" class="form-input"
                               value="Posyandu Belimbing" disabled>
                    </div>

                    <div class="space-y-3 mt-4">
                        <input type="text" name="kegiatan_1" class="form-input" placeholder="Kegiatan 1" disabled>
                        <input type="text" name="kegiatan_2" class="form-input" placeholder="Kegiatan 2" disabled>
                        <input type="text" name="kegiatan_3" class="form-input" placeholder="Kegiatan 3" disabled>
                        <input type="text" name="kegiatan_4" class="form-input" placeholder="Kegiatan 4" disabled>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
        <div class="flex justify-end gap-4 mt-5">
            <button type="button" id="addBtn" class="px-5 py-2 bg-green-600 text-white rounded-lg">
                Tambah Jadwal
            </button>
            <button type="submit" form="jadwalForm" id="saveBtn" class="px-5 py-2 bg-blue-600 text-white rounded-lg" disabled>
                Simpan
            </button>
        </div>
    </div>

</div>

<script>
    // Init calendar
    const calendar = flatpickr("#calendar", {
        inline: true,
        dateFormat: "Y-m-d",
        onChange: (dates, dateStr) => {
            document.getElementById('dateInput').value = dateStr;
        }
    });

    // Disable calendar awalnya
    document.querySelector(".flatpickr-calendar").classList.add("flatpickr-disabled");

    // Tombol Tambah Jadwal
    document.getElementById('addBtn').addEventListener('click', function () {
        // Kosongkan semua input kecuali default waktu & lokasi
        document.querySelectorAll('.form-input').forEach(i => {
            i.disabled = false;
            if(i.name !== 'waktu' && i.name !== 'lokasi') i.value = "";
        });

        // Set default waktu & lokasi
        document.querySelector('input[name="waktu"]').value = "08.00 – 11.00 WIB";
        document.querySelector('input[name="lokasi"]').value = "Posyandu Belimbing";

        // Enable tombol Simpan
        document.getElementById('saveBtn').disabled = false;

        // Aktifkan kalender
        document.querySelector(".flatpickr-calendar").classList.remove("flatpickr-disabled");
    });
</script>

@endsection