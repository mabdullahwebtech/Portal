@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-center">All Users</h2>

    <!-- Filter Section -->
    <div class="filters">
        <form class="filter-form" onsubmit="filterUsers(); return false;">
            <div class="search-container">
                <input type="text" id="search" placeholder="Search by Name or Email" class="search-input">
                <button type="submit" class="btn-search">Search</button>
            </div>
            <select id="roleFilter">
                <option value="">Filter by Role</option>
                <option value="admin">Admin</option>
                <option value="pmm">PMM</option>
                  <option value="pm">PM</option>
                <option value="user">User</option>
            </select>
        </form>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Profile</th>
                    <th>Name</th>
                    <th>Email</th>
                    Login
                    <th>Role</th>
                    <th>Manager</th>
                    <th>Edit</th>
                    <th>Delete</th>
                    <th>Assign Admin</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody id="userTableBody">
                @foreach ($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>
                        <div class="profile-image-container">
                            <img src="{{ $user->profile_pic ? asset('storage/'.$user->profile_pic) : asset('storage/img/profile.jpg') }}" alt="Profile Picture" class="avatar-img rounded-circle" onclick="enlargeImage(this)">
                        </div>
                    </td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td><a href="{{ route('admin.loginAsUser', $user->id) }}" class="btn btn-sm btn-primary" onclick="return confirm('Are you sure you want to login as this user?')">
    Login as {{ $user->name }}
</a></td>
                    <td>{{ ucfirst($user->role) }}</td>
                    <td>{{ $user->manager ? $user->manager->name : 'N/A' }}</td>
                    <td class="">
                        <button class="btn btn-danger">


                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn-btn-danger"><i class="fa fa-pencil">Edit</i></a> </button>
                    </td>
                    <td>
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline-form" onsubmit="return confirmDelete()">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete"><i class="fa fa-trash"></i></button>
                        </form>
                    </td>
                    <td>
                        @if(auth()->user()->role === 'admin')
                        <form action="{{ route('admin.users.updateManager', $user->id) }}" method="POST" class="inline-form">
                            @csrf
                            @method('PUT')
                            <select name="manager_id">
                                <option value="">No Manager</option>
                                @foreach ($managers as $manager)
                                    <option value="{{ $manager->id }}" {{ $user->manager_id == $manager->id ? 'selected' : '' }}>{{ $manager->name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn-assign"><i class="fa fa-check"></i></button>
                        </form>
                        @endif
                    </td>
                    <td>{{ $user->created_at->format('d M Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modal for Enlarged Image -->
<div id="imageModal" class="modal">
    <span class="close" onclick="closeModal()">&times;</span>
    <img class="modal-content" id="modalImage">
</div>

@endsection

<style>
/* General Styles */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

h2 {
    font-size: 24px;
    margin-bottom: 20px;
}

/* Filter Section */
.filters {
    margin-bottom: 20px;
}

.filter-form {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.filter-form input,
.filter-form select {
    padding: 6px;
    border: 1px solid #ccc;
    border-radius: 4px;
    flex: 1 1 200px;
    height: 40px;
}

.filter-form .btn-search {
    padding: 6px 12px;
    background-color: #007bff;
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.filter-form .btn-search:hover {
    background-color: #0056b3;
}

/* Search Input */
.search-container {
    display: flex;
    gap: 10px;
    align-items: center;
}

.search-input {
    padding: 6px;
    width: 80%;
    height: 30px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

.search-input:focus {
    outline: none;
}

.btn-search {
    padding: 6px 12px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

/* Table Styles */
.table-container {
    overflow-x: auto;
    width: 100%;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}

table th,
table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

table th {
    background-color: #f8f9fa;
    font-weight: bold;
}

table tr:nth-child(even) {
    background-color: #f2f2f2;
}

/* Profile Image */
.profile-image-container img {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    cursor: pointer;
    transition: transform 0.2s;
}

.profile-image-container img:hover {
    transform: scale(1.1);
}

/* Actions */
.actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.actions .btn-edit,
.actions .btn-delete,
.actions .btn-assign {
    padding: 6px 12px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 14px;
}

.actions .btn-edit {
    background-color: #ffc107;
    color: #000;
}

.actions .btn-delete {
    background-color: #dc3545;
    color: #fff;
}

.actions .btn-assign {
    background-color: #28a745;
    color: #fff;
}

/* Modal Styles */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    padding-top: 60px;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.9);
}

.modal-content {
    margin: auto;
    display: block;
    max-width: 80%;
    max-height: 80%;
}

.close {
    position: absolute;
    top: 20px;
    right: 35px;
    color: #fff;
    font-size: 40px;
    font-weight: bold;
    cursor: pointer;
}

.close:hover {
    color: #ccc;
}

/* Responsive Styles */
@media (max-width: 768px) {
    .filter-form {
        flex-direction: column;
        gap: 5px;
        height: 35px;
    }

    .search-input {
        width: 80%;
        height: 30px;
    }

    .btn-search {
        width: 100%;
        padding: 8px 12px;
    }

    .table-container {
        overflow-x: scroll;
    }

    table {
        min-width: 600px;
    }

    .actions {
        flex-direction: column;
    }
}
</style>

<script>
// Filter Users Function
function filterUsers() {
    const searchInput = document.getElementById('search').value.toLowerCase();
    const roleFilter = document.getElementById('roleFilter').value.toLowerCase();
    const rows = document.querySelectorAll('#userTableBody tr');

    rows.forEach(row => {
        const name = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
        const email = row.querySelector('td:nth-child(4)').textContent.toLowerCase();
        const role = row.querySelector('td:nth-child(5)').textContent.toLowerCase();

        const matchesSearch = name.includes(searchInput) || email.includes(searchInput);
        const matchesRole = roleFilter ? role.includes(roleFilter) : true;

        if (matchesSearch && matchesRole) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Enlarge Image Function
function enlargeImage(img) {
    const modal = document.getElementById('imageModal');
    const modalImg = document.getElementById('modalImage');
    modal.style.display = 'block';
    modalImg.src = img.src;
}

// Close Modal Function
function closeModal() {
    document.getElementById('imageModal').style.display = 'none';
}

// Confirm Delete Function
function confirmDelete() {
    return confirm('Are you sure you want to delete this user?');
}
</script>
