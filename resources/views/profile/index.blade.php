@extends('layouts.dashboard')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-body p-4">
                    <h3 class="text-center text-dark fw-bold mb-4">Profile</h3>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Profile Picture -->
                        <div class="text-center mb-3">
                            <img src="{{ asset('storage/' . Auth::user()->profile_pic) }}"
                                 class="rounded-circle shadow-sm img-thumbnail"
                                 width="120" height="120"
                                 id="profileImagePreview">
                            <br>
                            <label class="btn btn-outline-primary btn-sm mt-2">
                                Change Image
                                <input type="file" name="profile_pic" id="profileImageInput" hidden>
                            </label>
                        </div>

                        <!-- Name -->
                        <div class="form-group mb-3">
                            <label for="name" class="fw-semibold">Name</label>
                            <input type="text" class="form-control" name="name" value="{{ old('name', Auth::user()->name) }}" required>
                        </div>

                        <!-- Email -->
                        <div class="form-group mb-3">
                            <label for="email" class="fw-semibold">Email</label>
                            <input type="email" class="form-control" name="email" value="{{ old('email', Auth::user()->email) }}" required>
                        </div>

                        <!-- Phone -->
                        <div class="form-group mb-3">
                            <label for="phone" class="fw-semibold">Phone</label>
                            <input type="text" class="form-control" name="phone" value="{{ old('phone', Auth::user()->contact) }}">
                        </div>

                        
                        <div class="form-group">
            <label for="password">Password (Leave blank to keep current password)</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="password_confirmation" name="password_confirmation">
        </div>

                        <!-- Save Button -->
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary btn-lg shadow-sm">Update Profile</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Profile Image Preview -->
<script>
    document.getElementById('profileImageInput').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profileImagePreview').src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
</script>

@endsection
