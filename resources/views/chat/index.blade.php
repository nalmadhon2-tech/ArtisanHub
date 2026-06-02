@extends('frontend.layout.app')

@section('title', 'Chat')

@section('styles')
<style>
    .chat-wrap { max-width: 700px; margin: 2rem auto; padding: 0 1rem; }
    .chat-header { background: #fff; border: 1px solid #eee; border-radius: 16px; padding: 1.25rem 1.5rem; margin-bottom: 1rem; display: flex; align-items: center; gap: 12px; }
    .chat-av { width: 44px; height: 44px; border-radius: 50%; background: #E1F5EE; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #2D6A4F; font-size: 16px; }
    .chat-box { background: #fff; border: 1px solid #eee; border-radius: 16px; padding: 1.25rem; height: 420px; overflow-y: auto; margin-bottom: 1rem; display: flex; flex-direction: column; gap: 10px; }
    .chat-footer { display: flex; gap: 10px; }
    .chat-input { flex: 1; border: 1px solid #eee; border-radius: 50px; padding: 12px 20px; font-size: 14px; outline: none; font-family: inherit; }
    .chat-input:focus { border-color: #2D6A4F; }
    .chat-send { background: #2D6A4F; color: #fff; border: none; border-radius: 50px; padding: 12px 28px; font-size: 14px; font-weight: 600; cursor: pointer; }
    .chat-send:hover { background: #1b4332; }
    .msg-wrap-me { display: flex; justify-content: flex-end; }
    .msg-wrap-them { display: flex; justify-content: flex-start; }
    .msg-bubble-me { background: #2D6A4F; color: #fff; padding: 10px 16px; border-radius: 18px; font-size: 14px; line-height: 1.5; max-width: 70%; }
    .msg-bubble-them { background: #F8F6F2; color: #333; padding: 10px 16px; border-radius: 18px; font-size: 14px; line-height: 1.5; max-width: 70%; }
    .msg-time { font-size: 11px; color: #aaa; margin-top: 3px; }
</style>
@endsection

@section('content')
@php
    $myId = auth('customer')->id() ?? auth('artisan')->id() ?? 0;
@endphp

<div class="chat-wrap">

    {{-- Header --}}
    <div class="chat-header">
        <div class="chat-av">
            {{ strtoupper(substr($receiver->artisan_name ?? $receiver->name ?? 'A', 0, 2)) }}
        </div>
        <div>
            <div style="font-weight:700; font-size:16px;">{{ $receiver->artisan_name ?? $receiver->name }}</div>
            <div style="font-size:12px; color:#aaa;">Artisan</div>
        </div>
    </div>

    {{-- صندوق الرسائل --}}
    <div class="chat-box" id="chat-box">
        @foreach($messages as $msg)
            <div class="{{ $msg->sender_id == $myId ? 'msg-wrap-me' : 'msg-wrap-them' }}">
                <div>
                    <div class="{{ $msg->sender_id == $myId ? 'msg-bubble-me' : 'msg-bubble-them' }}">
                        {{ $msg->body }}
                    </div>
                    <div class="msg-time" style="text-align:{{ $msg->sender_id == $myId ? 'right' : 'left' }}">
                        {{ \Carbon\Carbon::parse($msg->created_at)->format('h:i A') }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    

    {{-- حقل الإرسال --}}
    <div class="chat-footer">
        <input type="text" id="message-input" class="chat-input" placeholder="اكتب رسالتك...">
        <button onclick="sendMessage()" class="chat-send">إرسال</button>
    </div>

</div>
@endsection

@section('scripts')
<script>
    const receiverId = {{ $receiver->id }};
    const fetchUrl = "{{ route('chat.fetch', $receiver->id) }}";
    const sendUrl = "{{ route('chat.send') }}";
    const token = "{{ csrf_token() }}";
    const myId = {{ auth('customer')->id() ?? auth('artisan')->id() ?? 0 }};

    async function sendMessage() {
        const input = document.getElementById('message-input');
        const body = input.value.trim();
        if (!body) return;

        await fetch(sendUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify({ body: body, receiver_id: receiverId })
        });

        input.value = '';
        loadMessages();
    }

    async function loadMessages() {
        const res = await fetch(fetchUrl);
        const messages = await res.json();
        const box = document.getElementById('chat-box');

        box.innerHTML = messages.map(msg => `
            <div style="display:flex; justify-content:${msg.sender_id == myId ? 'flex-end' : 'flex-start'}">
                <div>
                    <div class="${msg.sender_id == myId ? 'msg-bubble-me' : 'msg-bubble-them'}">
                        ${msg.body}
                    </div>
                    <div class="msg-time" style="text-align:${msg.sender_id == myId ? 'right' : 'left'}">
                        ${new Date(msg.created_at).toLocaleTimeString('en-US', {hour:'2-digit', minute:'2-digit'})}
                    </div>
                </div>
            </div>
        `).join('');

        box.scrollTop = box.scrollHeight;
    }

    setInterval(loadMessages, 3000);

    document.getElementById('message-input').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') sendMessage();
    });

    window.onload = () => {
        const box = document.getElementById('chat-box');
        box.scrollTop = box.scrollHeight;
    };
</script>
@endsection
