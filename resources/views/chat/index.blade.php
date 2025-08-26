@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Users List</h3>

        <!-- List All Users with Chat Button -->
        <ul class="list-group">
            @foreach($users as $user)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>{{ $user->name }}</span>
                    <a href="{{ route('chat.show', $user->id) }}" class="btn btn-primary btn-sm">Chat</a>
                </li>
            @endforeach
        </ul>
    </div>
@endsection
