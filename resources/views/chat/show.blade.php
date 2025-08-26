
@extends('layouts.app')

@section('content')
    <div class="chat-container">
        <!-- Header -->
        <div class="chat-header">
            <div class="header-content">
                <span class="back-icon">&#8592;</span>
                <div class="user-info">
                    {{-- <h3>Chat with {{ $receiver->name }}</h3> --}}
                    <span class="user-name">{{ $receiver->name }}</span>
                    <span class="user-status">Online</span>
                </div>
                <span class="settings-icon">&#9881;</span>
            </div>
        </div>

        <!-- Chat Box -->
        <div class="chat-box" id="chat-box">
            @if($messages->isEmpty())
                <div class="no-messages">
                    No messages yet.
                </div>
            @else
                @foreach($messages as $message)
                    <div class="message @if($message->sender_id == auth()->id()) sent @else received @endif" data-message-id="{{ $message->id }}">
                        <div class="message-text">
                            {{ $message->message }}
                        </div>
                        <small class="message-time">{{ $message->created_at->diffForHumans() }}</small>
                    </div>
                @endforeach
            @endif
        </div>

        <!-- Send Message Form -->
        <div class="message-input-container">

            {{-- <form method="POST" action="{{ route('usersend-message') }}"> --}}
            <form action="{{ route('usersend-message', $receiver->id) }}" method="POST" class="message-form">
                @csrf
                <textarea name="message" class="message-input" placeholder="Type a message..." required></textarea>
                <button type="submit" class="send-button">&#10148;</button>
            </form>
        </div>
    </div>
@endsection






<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
    }

    .chat-container {
        display: flex;
        flex-direction: column;
        height: 80vh;
        background-color: #f0f0f0;
    }

    .chat-header {
        background-color: #075e54;
        color: white;
        padding: 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .header-content {
        display: flex;
        align-items: center;
        width: 100%;
    }

    .back-icon, .settings-icon {
        font-size: 24px;
        cursor: pointer;
    }

    .user-info {
        flex-grow: 1;
        text-align: center;
    }

    .user-name {
        font-size: 18px;
        font-weight: bold;
    }

    .user-status {
        font-size: 14px;
        color: #ccc;
    }

    .chat-box {
        flex-grow: 1;
        overflow-y: auto;
        padding: 10px;
        background-color: #e5ddd5;
        display: flex;
        flex-direction: column;
    }

    .message {
        max-width: 70%;
        margin-bottom: 10px;
        padding: 8px 12px;
        border-radius: 8px;
        position: relative;
    }

    .sent {
        background-color: #dcf8c6;
        align-self: flex-end;
        margin-left: auto;
    }

    .received {
        background-color: white;
        align-self: flex-start;
        margin-right: auto;
    }

    .message-text {
        font-size: 14px;
    }

    .message-time {
        font-size: 12px;
        color: #999;
        display: block;
        margin-top: 5px;
    }

    .no-messages {
        text-align: center;
        color: #999;
        margin-top: 20px;
    }

    .message-input-container {
        background-color: white;
        padding: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .message-form {
        display: flex;
        flex-grow: 1;
        align-items: center;
        gap: 10px;
    }

    .message-input {
        flex-grow: 1;
        border: 1px solid #ccc;
        border-radius: 20px;
        padding: 10px;
        resize: none;
        outline: none;
        font-size: 14px;
        height: 40px;
    }

    .send-button {
        background-color: #075e54;
        color: white;
        border: none;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .send-button:hover {
        background-color: #128c7e;
    }
</style>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const chatBox = document.getElementById('chat-box');
        chatBox.scrollTop = chatBox.scrollHeight;
    });
</script>
