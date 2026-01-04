@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-20 flex flex-col h-[80vh]">

    <!-- HEADER -->
    <div class="mb-4">
        <h1 class="text-xl font-bold text-sky-700">
            Chat Konsultasi
        </h1>
        <p class="text-sm text-gray-500">
            Konsultasi dengan Bidan
        </p>
    </div>

    <!-- BOX CHAT -->
    <div class="flex-1 bg-[#f0f2f5] p-4 rounded-xl overflow-y-auto space-y-3">

        @forelse ($chat as $c)
            @if ($c->sender_id == auth()->id())
                <!-- CHAT USER -->
                <div class="flex justify-end">
                    <div class="max-w-xs bg-sky-500 text-white px-4 py-2 rounded-2xl rounded-br-none shadow">
                        <p class="text-sm">
                            {{ $c->message }}
                        </p>
                        <span class="text-[10px] text-sky-100 block text-right mt-1">
                            Saya
                        </span>
                    </div>
                </div>
            @else
                <!-- CHAT BIDAN -->
                <div class="flex justify-start">
                    <div class="max-w-xs bg-white text-gray-800 px-4 py-2 rounded-2xl rounded-bl-none shadow">
                        <p class="text-sm">
                            {{ $c->message }}
                        </p>
                        <span class="text-[10px] text-gray-400 block mt-1">
                            Bidan
                        </span>
                    </div>
                </div>
            @endif
        @empty
            <p class="text-center text-gray-500 text-sm">
                Belum ada pesan
            </p>
        @endforelse

    </div>

    <!-- FORM INPUT -->
    <form
        action="{{ route('konsultasi.chat.send') }}"
        method="POST"
        class="mt-4 flex gap-2 items-center bg-white p-3 rounded-xl shadow"
    >
        @csrf

        <!-- WAJIB: konsultasi_id -->
        <input type="hidden" name="konsultasi_id" value="{{ $konsultasi->id }}">

        <textarea
            name="message"
            rows="1"
            class="flex-1 resize-none border rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-sky-400"
            placeholder="Ketik pesan..."
            required
        ></textarea>

        <button
            type="submit"
            class="bg-sky-500 hover:bg-sky-600 text-white px-4 py-2 rounded-full"
        >
            Kirim
        </button>
    </form>

</div>
@endsection
