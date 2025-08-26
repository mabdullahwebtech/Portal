<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Star Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}"> <!-- Optional custom styles -->

    <style>



.notification-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    font-size: 12px;
    padding: 4px 6px;
    border-radius: 50%;
    min-width: 18px;
    min-height: 18px;
    display: flex;
    margin-right: 20px;

    align-items: center;
    justify-content: center;
    box-shadow: 0 0 5px rgba(0, 0, 0, 0.3);
}

i.fas.fa-bell {
    font-size: 22px; /* Adjust the icon size */
    cursor: pointer;
    transition: transform 0.2s ease-in-out;
    margin-right: 20px;
}

i.fas.fa-bell:hover {
    transform: scale(1.1);
}

        /* Sidebar Styling */
        .sidebar {
            position: fixed;
            top: 0;
            left: -250px; /* Initially hide the sidebar */
            height: 100%;
            background-color: #343a40;
            transition: left 0.3s ease;
            z-index: 999;
            width: 250px; /* Sidebar width for larger screens */
        }

        .sidebar.open {
            left: 0;
        }

        .sidebar-header {
            padding: 15px;
            background-color: #222;
            color: white;
            text-align: center;
        }

        .sidebar-header h4 {
            margin: 0;
            font-size: 20px;
        }

        .sidebar ul {
            padding-left: 0;
            list-style: none;
        }

        .sidebar ul li {
            padding: 15px;
            border-bottom: 1px solid #444;
        }

        .sidebar ul li a {
            text-decoration: none;
            color: #ddd;
            font-size: 16px;
        }

        .sidebar ul li a:hover {
            background-color: #007bff;
            color: white;
        }

        .sidebar ul li a .fas {
            margin-right: 10px;
        }

        .sidebar .submenu {
            display: none;
            list-style: none;
            padding-left: 20px;
        }

        .sidebar .submenu li a {
            font-size: 14px;
        }

        .sidebar .submenu.open {
            display: block;
        }

        .main-content {
            padding: 10px;
            transition: margin-left 0.3s ease;
            margin-left: 0; /* Default margin for mobile */
        }

        /* Desktop view */
        @media screen and (min-width: 768px) {
            .sidebar {
                left: 0; /* Sidebar is always visible on larger screens */
                width: 240px; /* Sidebar width for larger screens */
            }

            .main-content {
                margin-left: 230px;
                margin-top: -50px; /* Adjust content to accommodate the sidebar */
                 /* Adjust content to accommodate the sidebar */
            }
        }

        /* Mobile view */
        @media screen and (max-width: 768px) {
            .sidebar {
                width: 50%; /* Sidebar takes full width on mobile */
                left: -100%; /* Initially hide the sidebar */
            }

            .sidebar.open {
                left: 0;
            }




            .main-content {
                margin-left: -35px;
                margin-right: -35px;
                margin-top: -65px;

                 /* No sidebar margin on mobile */
            }


            .navbar-toggler {
                display: block;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-light bg-light fixed-top">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" aria-expanded="false" aria-label="Toggle navigation" onclick="toggleSidebar()">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Message, Notification, Profile Icons -->
            <div class="d-flex">
                {{-- <i class="fas fa-comment me-3" style="font-size: 24px;"></i>
                <li class="nav-item"> --}}
                    <a href="{{ route('notifications.show') }}" class="nav-link">
                        <div style="position: relative; display: inline-block;">
                            <i class="fas fa-bell fa-lg text-dark"></i>
                            <span id="notification-count" class="badge bg-danger notification-badge">0</span>
                        </div>


                    </a>
                </li>
                <i class="fas fa-user me-3" style="font-size: 24px;"></i>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="sidebar bg-dark" id="sidebar">
        <div class="sidebar-header">
            <h4>Admin Panel</h4>
        </div>
        <ul class="list-unstyled">
            <li><a href="{{ route('pmm.dashboard') }}" class="sidebar-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li>

                <a href="#" class="sidebar-link" onclick="toggleSubmenu('products')"><i class="fas fa-cogs"></i> Products <i class="fas fa-chevron-down float-end"></i></a>
                <ul id="products" class="submenu">
                    <li><a href="{{ route('pmm.add_products') }}">Add Products</a></li>
                    <li><a href="{{ route('pmm.myProducts') }}">View Products</a></li>
                </ul>
            </li>
            <li>
                <a href="#" class="sidebar-link" onclick="toggleSubmenu('orders')"><i class="fas fa-box"></i> Orders <i class="fas fa-chevron-down float-end"></i></a>
                <ul id="orders" class="submenu">
                    <li><a href="{{ route('pmm.orders.index') }}"> All Orders</a></li>
                    <li><a href="{{ route('pmm.orders.ordered') }}"> Ordered</a></li>

                    <li><a href="{{ route('pmm.orders.reviewed') }}">Reviewed</a></li>
                    <li><a href="{{ route('pmm.orders.refunded') }}">Refunded</a></li>
                    <li><a href="{{ route('pmm.orders.delivered') }}">Delivered</a></li>
                    <li><a href="{{ route('pmm.orders.onhold') }}">On Hold</a></li>
                    <li><a href="{{ route('pmm.orders.canceled') }}">Cancelled</a></li>

                </ul>
            </li>
            <li><a href="{{ route('pmm.users.index') }}" class="sidebar-link"><i class="fas fa-users"></i> Users</a></li>
            <li><a href="{{ route('pmm.createPMForm') }}" class="sidebar-link"><i class="fas fa-users"></i> Add Users</a></li>
            <li><a href="{{ route('logout') }}" class="sidebar-link"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            {{-- <li> <a href="{{ route('notifications.show') }}" class="btn btn-primary">
                Go to Notifications
            </a></li> --}}
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container mt-5 pt-5">
            <!-- Your page content here -->
            <main class="container mt-3">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>

    <script>


function fetchNotifications() {
    fetch("{{ url('/notifications/count') }}", {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => {
        console.log("Notification Count:", data.count); // Debugging
        let countSpan = document.getElementById('notification-count');
        if (countSpan) {
            if (data.count > 0) {
                countSpan.innerText = data.count;
                countSpan.style.display = 'inline-block';
            } else {
                countSpan.style.display = 'none';
            }
        }
    })
    .catch(error => console.error("Error fetching notifications:", error));
}

document.addEventListener("DOMContentLoaded", function () {
    fetchNotifications(); // Initial Load
    setInterval(fetchNotifications, 5000); // Refresh every 5 seconds
});

        // Function to toggle sidebar on click
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('open');
        }

        // Function to toggle submenus under Products and Orders
        function toggleSubmenu(menuId) {
            const submenu = document.getElementById(menuId);
            submenu.classList.toggle('open');
        }

        // Close the sidebar if clicked outside
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const sidebarToggler = document.querySelector('.navbar-toggler');
            if (!sidebar.contains(event.target) && !sidebarToggler.contains(event.target)) {
                sidebar.classList.remove('open');
            }
        });


    function fetchNotifications() {
        fetch("{{ url('/notifications/count') }}")
            .then(response => response.json())
            .then(data => {
                let count = data.count;
                let countSpan = document.getElementById('notification-count');
                if (count > 0) {
                    countSpan.innerText = count;
                    countSpan.style.display = 'inline-block';
                } else {
                    countSpan.style.display = 'none';
                }
            });
    }

    setInterval(fetchNotifications, 5000); // Refresh count every 5 seconds
    fetchNotifications(); // Load count initially



    </script>
</body>
</html>
