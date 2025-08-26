@extends('layouts.app')

@section('content')
<div class="container mt-5">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-hover table-bordered shadow-sm">
            <thead class="table-dark text-white">
                <tr class="text-center">
                    <th>ID</th>
                    <th>Profile</th>
                    <th>Name</th>
                    <th>Referal</th>
                    <th>Email</th>
                    <th>Chat</th>
                    <th>View</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr class="text-center align-middle user-row">
                        <td>{{ $user->id }}</td>
                        <td>
                            <img src="{{ $user->profile_pic ? asset('storage/'.$user->profile_pic) : asset('storage/img/profile.jpg') }}"
                                 alt="Profile Picture" class="avatar-img rounded-circle" onclick="enlargeImage(this)">
                        </td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->referrals_count }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <a href="{{ route('chat.show', $user->id) }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-chat-dots-fill">Chat</i>
                            </a>
                        </td>
                        <td>
                            <a href="{{ route('user.profile', $user->id) }}" class="btn btn-outline-info btn-sm">
                                <i class="fas fa-user"></i>
                            </a>
                        </td>
                        <td>
                            <span id="status-badge-{{ $user->id }}"
                                  class="badge {{ $user->status ? 'bg-success' : 'bg-danger' }} status-badge">
                                <i class="bi {{ $user->status ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }}"></i>
                                {{ $user->status ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <button id="toggle-btn-{{ $user->id }}"
                                class="btn {{ $user->status ? 'btn-danger' : 'btn-success' }} btn-sm action-btn"
                                onclick="toggleStatus({{ $user->id }}, {{ $user->status }})">
                            {{ $user->status ? 'Deactivate' : 'Activate' }}
                        </button>

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modal for Enlarged Image -->
<div id="imageModal" class="modal" onclick="closeModal()">
    <span class="close">&times;</span>
    <img class="modal-content" id="enlargedImage">
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
   function toggleStatus(userId, currentStatus) {
    const action = currentStatus ? 'deactivate' : 'activate';
    const confirmText = currentStatus ?
        "User will be inactive and role changed to 'user'." :
        "User will be active and role changed to 'pm'.";

    Swal.fire({
        title: `Are you sure you want to ${action} this user?`,
        text: confirmText,
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: `Yes, ${action} it!`
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/toggle-user-status/${userId}`, {
                method: "PATCH",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({ status: !currentStatus })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status !== undefined) {
                    let btn = document.getElementById(`toggle-btn-${userId}`);
                    btn.innerHTML = data.status ?
                        '<i class="bi bi-x-circle"></i>' :
                        '<i class="bi bi-check-circle"></i>';
                    btn.className = data.status ?
                        'btn btn-danger btn-sm action-btn' :
                        'btn btn-success btn-sm action-btn';

                    let badge = document.getElementById(`status-badge-${userId}`);
                    badge.innerHTML = data.status ?
                        '<i class="bi bi-check-circle-fill"></i> Active' :
                        '<i class="bi bi-x-circle-fill"></i> Inactive';
                    badge.className = data.status ?
                        'badge bg-success status-badge' :
                        'badge bg-danger status-badge';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error', 'Something went wrong while updating the status.', 'error');
            });
        }
    });
}

// Image Enlargement
function enlargeImage(imgElement) {
    var modal = document.getElementById("imageModal");
    var modalImg = document.getElementById("enlargedImage");
    modal.style.display = "block";
    modalImg.src = imgElement.src;
}

function closeModal() {
    document.getElementById("imageModal").style.display = "none";
}
</script>

<style>
/* General Table Styling */
.table-hover tbody tr:hover {
    background-color: #f8f9fa;
}

/* Profile Image Styling */
.avatar-img {
    width: 50px;
    height: 50px;
    object-fit: cover;
    cursor: pointer;
    transition: transform 0.2s ease-in-out;
}

.avatar-img:hover {
    transform: scale(1.1);
}

/* Action Button Styling */
.action-btn {
    transition: all 0.3s ease-in-out;
    font-size: 14px;
    padding: 6px 10px;
}

.action-btn:hover {
    transform: scale(1.1);
}

/* Status Badge */
.status-badge {
    font-size: 14px;
    padding: 6px 10px;
}

/* Modal Styling */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    padding-top: 100px;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.7);
}

.modal-content {
    margin: auto;
    display: block;
    max-width: 90%;
    max-height: 80vh;
}

.close {
    position: absolute;
    top: 50px;
    right: 100px;
    color: white;
    font-size: 40px;
    font-weight: bold;
    cursor: pointer;
}

.close:hover {
    color: #f1c40f;
}
</style>
@endsection
