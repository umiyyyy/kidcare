@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-20">
    <h1 class="text-2xl font-bold text-sky-700 mb-4">Chat dengan Bidan</h1>

    <div class="bg-white p-5 rounded-xl shadow-lg h-96 overflow-y-auto mb-4 border">
        @foreach($chat as $c)
        <div class="mb-3">
            <p class="{{ $c->sender == 'user' ? 'text-right text-sky-600' : 'text-left text-green-600' }}">
                <strong>{{ ucfirst($c->sender) }}</strong>:
                {{ $c->message }}
            </p>
        </div>
        @endforeach
    </div>

    <form action="{{ route('konsultasi.chat.send') }}" method="POST">
        @csrf
        <input type="hidden" name="konsultasi_id" value="{{ $konsultasi->id }}">

        <textarea name="message" class="w-full border p-3 rounded-lg" placeholder="Ketik pesan..."></textarea>
        <button class="mt-3 bg-sky-500 hover:bg-sky-600 text-white py-2 px-5 rounded-lg">
            Kirim Pesan
        </button>
    </form>
</div>
@endsection
