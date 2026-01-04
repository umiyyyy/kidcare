@extends('layouts.app')

@section('title', 'Profil Bidan')

@section('content')
<div class="flex-1 flex flex-col min-h-screen text-gray-800">

    <!-- TITLE -->
    <div class="px-8 mt-2">
       
    </div>

    <!-- CONTENT -->
    <div class="mt-2 flex flex-col lg:flex-row justify-center items-start gap-8 p-8">

        <!-- 🔹 CARD KIRI (PROFIL) -->
        <section class="w-full max-w-sm bg-white overflow-hidden rounded-2xl shadow-lg border border-gray-200 flex flex-col">

            <form id="profileForm" action="{{ route('profilbidan.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- HEADER -->
                <div class="bg-gradient-to-r from-sky-600 to-sky-400 h-24 w-full"></div>

                <!-- BODY -->
                <div class="flex flex-col items-center px-6 pb-6 -mt-14">

                    <!-- Foto -->
                    <label for="profilePicInput" class="cursor-pointer group">
                        <img id="profilePicPreview"
                             src="{{ optional($bidan)->foto ? asset('storage/' . $bidan->foto) : asset('default.png') }}"
                             class="w-32 h-32 rounded-full border-4 border-white shadow-md group-hover:opacity-80">
                        <input type="file" id="profilePicInput" name="foto" class="hidden" accept="image/*" disabled>
                    </label>

                    <!-- Field Editable -->
                    <input id="nama" type="text" name="nama"
                           class="text-xl font-semibold text-center text-gray-800 mt-3 tracking-wide border border-transparent rounded-md px-2 focus:border-sky-400 disabled:text-black disabled:bg-gray-100"
                           value="{{ old('nama', $bidan->nama ?? '') }}"
                           placeholder="Nama belum diisi" disabled>

                    <input id="nip" type="text" name="nip"
                           class="text-gray-800 text-sm text-center border border-transparent rounded-md px-2 focus:border-sky-400 disabled:text-black disabled:bg-gray-100"
                           value="{{ old('nip', $bidan->nip ?? '') }}"
                           placeholder="NIP belum diisi" disabled>

                    <div class="mt-4 text-gray-800 text-sm space-y-2 w-full text-center">
                        <input id="nomor_telepon" type="text" name="nomor_telepon"
                               class="w-full border border-transparent rounded-md text-gray-800 text-center px-2 focus:border-sky-400 disabled:text-black disabled:bg-gray-100"
                               value="{{ old('nomor_telepon', $bidan->nomor_telepon ?? '') }}"
                               placeholder="Telepon belum diisi" disabled>

                        <input id="email" type="email" name="email"
                               class="w-full border border-transparent rounded-md text-gray-800 text-center px-2 focus:border-sky-400 disabled:text-black disabled:bg-gray-100"
                               value="{{ old('email', $bidan->email ?? '') }}"
                               placeholder="Email belum diisi" disabled>

                        <input id="str" type="text" name="str"
                               class="w-full border border-transparent rounded-md text-gray-800 text-center px-2 focus:border-sky-400 disabled:text-black disabled:bg-gray-100"
                               value="{{ old('str', $bidan->str ?? '') }}"
                               placeholder="STR belum diisi" disabled>
                    </div>

                    <button type="button" id="editBtn"
                        class="w-full mt-6 bg-sky-600 hover:bg-sky-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                        Update Data
                    </button>

                    <button type="submit" id="saveBtn"
                        class="w-full mt-4 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition hidden">
                        Simpan
                    </button>
                </div>
            </form>
        </section>


        <!-- 🔹 CARD KANAN (FORM LANJUTAN) -->
        <section class="bg-white shadow-md rounded-xl p-6 w-full max-w-2xl border border-gray-200">

            <!-- PENDIDIKAN -->
            <div class="mb-6">
                <h3 class="text-base font-semibold text-gray-800 mb-2 flex items-center gap-2">
                    <i class="fa-solid fa-graduation-cap text-sky-600"></i> Pendidikan
                </h3>
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Institusi</label>
                        <input type="text" id="institusi" name="institusi"
                               class="w-full border border-gray-300 rounded-md px-3 py-2 text-gray-800 focus:ring-1 focus:ring-sky-500 focus:outline-none disabled:text-black disabled:bg-gray-100"
                               value="{{ old('institusi', $bidan->institusi ?? '') }}"
                               placeholder="Institusi belum diisi" disabled>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tahun Lulus</label>
                        <input type="text" id="tahun_lulus" name="tahun_lulus"
                               class="w-full border border-gray-300 rounded-md px-3 py-2 text-gray-800 focus:ring-1 focus:ring-sky-500 focus:outline-none disabled:text-black disabled:bg-gray-100"
                               value="{{ old('tahun_lulus', $bidan->tahun_lulus ?? '') }}"
                               placeholder="Tahun lulus belum diisi" disabled>
                    </div>
                </div>
            </div>

                       <!-- PENGALAMAN -->
            <div>
                <h3 class="text-base font-semibold text-gray-800 mb-2 flex items-center gap-2">
                    <i class="fa-solid fa-briefcase text-sky-600"></i> Pengalaman
                </h3>

                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tempat Bekerja</label>
                        <input type="text" id="tempat_kerja" name="tempat_kerja"
                               class="w-full border border-gray-300 rounded-md px-3 py-2 text-gray-800 focus:ring-1 focus:ring-sky-500 focus:outline-none disabled:text-black disabled:bg-gray-100"
                               value="{{ old('tempat_kerja', $bidan->tempat_kerja ?? '') }}"
                               placeholder="Tempat bekerja belum diisi" disabled>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Lama Bekerja</label>
                        <input type="text" id="lama_kerja" name="lama_kerja"
                               class="w-full border border-gray-300 rounded-md px-3 py-2 text-gray-800 focus:ring-1 focus:ring-sky-500 focus:outline-none disabled:text-black disabled:bg-gray-100"
                               value="{{ old('lama_kerja', $bidan->lama_kerja ?? '') }}"
                               placeholder="Contoh: 3 tahun" disabled>
                    </div>
                </div>
            </div>

        </section>
    </div>
</div>

<!-- Script untuk mengaktifkan mode edit -->
<script>
    const editBtn = document.getElementById('editBtn');
    const saveBtn = document.getElementById('saveBtn');
    const inputs = document.querySelectorAll('input');

    editBtn.addEventListener('click', () => {
        inputs.forEach(input => input.disabled = false);
        editBtn.classList.add('hidden');
        saveBtn.classList.remove('hidden');
    });
</script>

@endsection