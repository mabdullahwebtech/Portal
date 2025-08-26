@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Messages</h3>

        <!-- Messages List -->
        <div class="messages">
            @foreach($messages as $message)
                <div class="message">
                    <strong>{{ $message->sender->name }}:</strong>
                    <p>{{ $message->message }}</p>
                    <small>{{ $message->created_at->diffForHumans() }}</small>
                </div>
            @endforeach
        </div>
    </div>
@endsection
