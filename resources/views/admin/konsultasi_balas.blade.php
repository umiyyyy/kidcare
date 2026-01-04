@extends('admin.layout')

@section('content')
<div class="card p-4">
    <h4>Balasan Konsultasi</h4>

    <form action="{{ route('admin.chat.send') }}" method="POST">
        @csrf
        <textarea class="form-control mb-3" name="pesan" rows="4" placeholder="Tulis balasan..."></textarea>
        <button class="btn btn-primary">Kirim Balasan</button>
    </form>
</div>
@endsection
