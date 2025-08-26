@extends('layouts.app')

@section('content')
<div class="container">
    <div class="email-box mx-auto mt-4" style="max-width: 600px;">
        <h2 class="text-center mb-4">Email Management</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Email Add Form -->
        <form method="POST" action="{{ route('emails.store') }}" class="mb-4">
            @csrf
            <div class="input-group">
                <input type="email" name="email" class="form-control" placeholder="Enter email" required>
                <button type="submit" class="btn btn-primary">Add Email</button>
            </div>
        </form>

        <!-- Email List -->
        <h4 class="mb-3">All Emails</h4>
        <ul class="list-group">
            @forelse($emails as $email)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    {{ $email->email }}
                    <form method="POST" action="{{ route('emails.destroy', $email->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this email?')">Delete</button>
                    </form>
                </li>
            @empty
                <li class="list-group-item text-muted">No emails added yet.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection

@section('styles')
    <style>
        body {
            background: linear-gradient(to right, #f8f9fa, #e3f2fd);
        }
        .email-box {
            background-color: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
    </style>
@endsection
