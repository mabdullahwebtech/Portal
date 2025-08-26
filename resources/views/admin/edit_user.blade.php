@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Edit User</h2>

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Name -->
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Email -->
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Profile Picture -->
        <div class="form-group">
            <label for="profile_pic">Profile Picture</label>
            <input type="file" class="form-control @error('profile_pic') is-invalid @enderror" id="profile_pic" name="profile_pic" onchange="previewImage()">
            @error('profile_pic')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            <!-- Current Profile Picture (if exists) -->
            @if ($user->profile_pic)
                <div>
                    <label>Current Profile Picture</label><br>
                    <img src="{{ asset('storage/' . $user->profile_pic) }}" id="current_profile_pic" alt="Profile Picture" style="max-width: 200px; max-height: 200px;">
                </div>
            @else
                <p>No profile picture uploaded.</p>
            @endif

            <!-- Image Preview Before Submit -->
            <div id="image_preview" style="display:none;">
                <label>Image Preview</label><br>
                <img id="preview_image" src="" alt="Preview Image" style="max-width: 200px; max-height: 200px;">
            </div>
        </div>

        <!-- Contact -->
        <div class="form-group">
            <label for="contact">Contact</label>
            <input type="text" class="form-control @error('contact') is-invalid @enderror" id="contact" name="contact" value="{{ old('contact', $user->contact) }}">
            @error('contact')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Description -->
        <div class="form-group">
            <label for="description">Description</label>
            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description">{{ old('description', $user->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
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

        <!-- Role -->
      <div class="form-group">
    <label for="role">Role</label>
    <select class="form-control @error('role') is-invalid @enderror" id="role" name="role" required>
        @foreach($roles as $roleKey => $roleName)
            <option value="{{ $roleKey }}" {{ old('role', $user->role) == $roleKey ? 'selected' : '' }}>
                {{ $roleName }}
            </option>
        @endforeach
    </select>
    @error('role')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

        <button type="submit" class="btn btn-primary">Update User</button>
    </form>
</div>

@section('scripts')
<script>
    function previewImage() {
        var file = document.getElementById("profile_pic").files[0];
        var reader = new FileReader();

        reader.onloadend = function () {
            var previewImage = document.getElementById("preview_image");
            var imagePreview = document.getElementById("image_preview");
            previewImage.src = reader.result;
            imagePreview.style.display = "block"; // Show the image preview
        }

        if (file) {
            reader.readAsDataURL(file); // Read the file as a data URL
        }
    }
</script>
@endsection

@endsection
