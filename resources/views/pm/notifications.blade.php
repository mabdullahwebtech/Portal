@extends('layouts.dashboard')

@section('content')

<style>
    @media (max-width: 768px) {
    .container-fluid {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
    }
}
</style>
<div class="container-fluid p-0">
    {{-- <h2 class="mb-4"><i class="fas fa-bell"></i> Notifications</h2> --}}

    @if ($notifications->isEmpty())
        <div class="alert alert-info">No new notifications.</div>
    @else
        <div class="list-group">
            @foreach ($notifications as $notification)
                <div class="list-group-item d-flex justify-content-between align-items-center border rounded shadow-sm p-3">
                    <div>
                        <i class="fas fa-shopping-cart text-primary"></i>
                        <strong>{{ $notification->message }}</strong>
                        <br>
                        <span class="text-muted small">{{ \Carbon\Carbon::parse($notification->created_at)->format('d M Y, h:i A') }}</span>
                    </div>

                    <div class="d-flex align-items-center">
                        <form action="{{ route('notifications.pmmarkAsRead', $notification->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fas fa-check-circle"></i> Mark as Read
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>



@endsection
