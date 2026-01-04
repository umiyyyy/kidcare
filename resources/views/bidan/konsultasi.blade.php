    @extends('bidan.app')


    @section('content')
    <style>
        .chat-wrapper {
            display: flex;
            border-radius: 12px;
            height: 75vh;
            overflow: hidden;
            background: white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        /* Sidebar list chat */
        .chat-list {
            width: 30%;
            background: #f7f7f7;
            border-right: 1px solid #ddd;
            overflow-y: auto;
        }

        .chat-user {
            padding: 15px;
            cursor: pointer;
            border-bottom: 1px solid #eee;
        }

        .chat-user:hover,
        .chat-user.active {
            background: #e8f5e9;
        }

        /* Chat box */
        .chat-box {
            width: 70%;
            display: flex;
            flex-direction: column;
            background: #fafafa;
        }

        .chat-header {
            padding: 15px;
            background: #2e7d32;
            color: white;
            font-weight: bold;
        }

        .messages {
            flex: 1;
            overflow-y: auto;
            padding: 15px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .msg {
            max-width: 70%;
            padding: 10px 14px;
            border-radius: 12px;
            font-size: 14px;
        }

        .msg.me {
            background: #c8e6c9;
            align-self: flex-end;
        }

        .msg.other {
            background: white;
            border: 1px solid #ddd;
            align-self: flex-start;
        }

        .chat-input {
            display: flex;
            padding: 12px;
            background: white;
            border-top: 1px solid #ddd;
        }

        .chat-input input {
            flex: 1;
            border-radius: 20px;
        }

        .chat-input button {
            border-radius: 50%;
            width: 45px;
            height: 45px;
        }
    </style>
<div class="chat-wrapper">

    <!-- LIST USER -->
  <div class="chat-list">
@foreach($users as $user)
    @php
        $lastChat = \App\Models\Chat::whereIn('sender_id', [auth()->id(), $user->id])
            ->whereIn('receiver_id', [auth()->id(), $user->id])
            ->orderBy('created_at', 'desc')
            ->first();
    @endphp

    <a href="{{ route('bidan.konsultasi', ['sender_id' => $user->id]) }}"
       class="chat-user {{ $activeUser && $activeUser->id == $user->id ? 'active' : '' }}"
       style="display:block;text-decoration:none;color:black">

        <strong>{{ $user->name }}</strong><br>

        <small class="text-muted">
            {{ $lastChat ? 'Terakhir: '.$lastChat->message : 'Belum ada pesan' }}
        </small>

    </a>
@endforeach
</div>


    <!-- CHAT BOX -->
    <div class="chat-box">
        <div class="chat-header">
            Chat dengan: {{ $activeUser->name ?? '-' }}
        </div>

        <div class="messages" id="messages">
            @foreach($chats as $chat)
                <div class="msg {{ $chat->sender_id == auth()->id() ? 'me' : 'other' }}">
                    {{ $chat->message }}
                </div>
            @endforeach
        </div>

        <div class="chat-input">
            <input type="text" id="messageInput" class="form-control"
                   placeholder="Ketik pesan...">
            <button type="button" class="btn btn-success ms-2" onclick="sendMessage()"><i class="bi bi-send-fill"></i></button>
        </div>
    </div>
</div>

<!-- SUPABASE -->
<script src="https://unpkg.com/@supabase/supabase-js@2"></script>
<script>
const supabaseClient = supabase.createClient(
  "{{ config('supabase.url') }}",
  "{{ config('supabase.anon_key') }}"
)

const AUTH_ID = {{ auth()->id() }}
const ACTIVE_ID = {{ $activeUser->id }}

const channel = supabaseClient
  .channel('chats-realtime')
  .on(
    'postgres_changes',
    {
      event: 'INSERT',
      schema: 'public',
      table: 'chats'
    },
    payload => {
      console.log('Realtime masuk:', payload)

      const chat = payload.new

      if (
        [chat.sender_id, chat.receiver_id].includes(AUTH_ID) &&
        [chat.sender_id, chat.receiver_id].includes(ACTIVE_ID)
      ) {
        const box = document.getElementById('messages')

        const div = document.createElement('div')
        div.className = `msg ${chat.sender_id === AUTH_ID ? 'me' : 'other'}`
        div.innerText = chat.message

        box.appendChild(div)
        box.scrollTop = box.scrollHeight
      }
    }
  )
  .subscribe(status => {
    console.log('Realtime status:', status)
  })
</script>


<script>
    
function sendMessage() {
    let input = document.getElementById("messageInput")
    let text = input.value.trim()
    if (!text) return

    fetch("{{ route('bidan.chat.kirim') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            receiver_id: {{ $activeUser->id }},
            message: text
        })
    })

    input.value = ""
}

</script>
@endsection