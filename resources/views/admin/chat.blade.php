@extends('admin.layout')

@section('content')
<style>
    .chat-card {
        background: #ffffff;
        border-radius: 18px;
        padding: 20px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        height: 85vh;
        display: flex;
        flex-direction: column;
    }

    .chat-header {
        border-bottom: 1px solid #eee;
        padding-bottom: 12px;
        margin-bottom: 15px;
    }

    .chat-header h5 {
        font-weight: 700;
        margin: 0;
    }

    .chat-box {
        flex: 1;
        overflow-y: auto;
        padding-right: 6px;
    }

    .msg {
        max-width: 75%;
        padding: 10px 15px;
        border-radius: 12px;
        margin-bottom: 12px;
        font-size: 14px;
        line-height: 1.4;
    }

    .msg.me {
        background: #dbeafe;
        align-self: flex-end;
        border-bottom-right-radius: 0;
    }

    .msg.user {
        background: #f1f5f9;
        align-self: flex-start;
        border-bottom-left-radius: 0;
    }

    .chat-input-area {
        border-top: 1px solid #eee;
        padding-top: 12px;
        display: flex;
        gap: 8px;
    }

    .chat-input-area input {
        border-radius: 10px;
    }

    .chat-input-area button {
        border-radius: 10px;
        padding: 0 20px;
    }
</style>

<div class="chat-card">

    <!-- HEADER -->
    <div class="chat-header d-flex justify-content-between align-items-center">
        <div>
            <h5>Rina Wijaya</h5>
            <small class="text-success">● Online</small>
        </div>

        <button class="btn btn-light">
            <i class="bi bi-x-circle"></i> End Chat
        </button>
    </div>

    <!-- CHAT AREA -->
    <div class="chat-box d-flex flex-column">

        <div class="msg user">
            Selamat pagi! Ada yang bisa saya bantu hari ini?
        </div>

        <div class="msg me">
            Pagi! Saya mau tanya soal pesanan saya.
        </div>

        <div class="msg user">
            Silakan kak, ada yang bisa saya bantu?
        </div>

        <div class="msg me">
            Pagi!
        </div>

    </div>

    <!-- INPUT AREA -->
    <form action="{{ route('admin.chat.send') }}" method="POST" class="chat-input-area">
        @csrf
        <input type="text" name="pesan" class="form-control" placeholder="Tulis pesan...">
        <button class="btn btn-primary">
            <i class="bi bi-send"></i>
        </button>
    </form>

</div>

@endsection
