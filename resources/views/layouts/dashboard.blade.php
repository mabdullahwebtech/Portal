<!DOCTYPE html>
<html lang="en">
<head>
        <link rel="icon" href="data:,">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-5735621868914818"
     crossorigin="anonymous"></script>
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>Dashboard</title>
<!--<link rel="icon" href="{{ asset('amazon.png') }}" sizes="48x48" type="image/png" />-->

<!-- Viewport meta tag -->
<meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />

  <!-- Fonts and icons -->
  <script src="{{ asset('assets/js/plugin/webfont/webfont.min.js') }}"></script>
  <script>
    WebFont.load({
      google: { families: ["Public Sans:300,400,500,600,700"] },
      custom: {
        families: [
          "Font Awesome 5 Solid",
          "Font Awesome 5 Regular",
          "Font Awesome 5 Brands",
          "simple-line-icons",
        ],
        urls: ["{{ asset('assets/css/fonts.min.css') }}"]
      },
      active: function () {
        sessionStorage.fonts = true;
      },
    });
  </script>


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

.sidebar-wrapper {
    background: #1E1E2D;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
}

.sidebar-content {
    padding: 10px;
}

.nav-item {
    margin-bottom: 10px;
}

.nav-item a {
    display: flex;
    align-items: center;
    color: #fff;
    font-size: 14px;
    padding: 12px 15px;
    border-radius: 6px;
    transition: all 0.3s ease-in-out;
}

.nav-item a:hover {
    background: #33354D;
    transform: translateX(5px);
}

.nav-item i {
    font-size: 18px;
    margin-right: 10px;
    color: #00D1B2;
}

.nav-item .badge {
    margin-left: auto;
    font-size: 12px;
    padding: 5px 8px;
    border-radius: 10px;
}

.badge-success {
    background: #00D1B2;
    color: #fff;
}

.badge-danger {
    background: #E74C3C;
    color: #fff;
}

#notification-count {
    font-size: 12px;
    background: #E74C3C;
    color: #fff;
    padding: 4px 6px;
    border-radius: 50%;
    font-weight: bold;
}

.caret {
    transition: all 0.3s ease-in-out;
}

.nav-item a[aria-expanded="true"] .caret {
    transform: rotate(180deg);
}

.collapse {
    padding-left: 15px;
}

.sub-item {
    color: #BBB;
    font-size: 13px;
    transition: color 0.3s ease-in-out;
}

.sub-item:hover {
    color: #fff;
}



</style>
  <!-- CSS Files -->
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/plugins.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/kaiadmin.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />
  <style>
      .main-content {
    margin-top: 100px; /* Adjust to your preference */
  }
  </style>
</head>
<body>
  <div class="wrapper">
    <!-- Sidebar -->
  <div class="sidebar" data-background-color="dark" >

      <div class="sidebar-logo">
        <div class="logo-header" data-background-color="dark">
            
         <a href="{{ asset('index.html') }}" class="logo">
              <h3 class= "text-light" color= "light">Star Influencers</h3>
            <!--<img src="{{ asset('assets/img/kaiadmin/logo_light.svg') }}" alt="navbar brand" class="navbar-brand" height="20" />-->
          </a>
          <div class="nav-toggle">
            <button class="btn btn-toggle toggle-sidebar">
              <i class="gg-menu-right"></i>
            </button>
            <button class="btn btn-toggle sidenav-toggler">
              <i class="gg-menu-left"></i>
            </button>
          </div>
          <button class="topbar-toggler more">
            <i class="gg-more-vertical-alt"></i>
          </button>
        </div>
      </div>
      
      
      
      
      <div class="sidebar-wrapper scrollbar scrollbar-inner">
          
          
          
        <div class="sidebar-content">
          <ul class="nav nav-secondary">
            <li class="nav-item topbar-icon">
                <a href="{{ route('notifications.pmshow') }}" class="nav-link">
                  <i class="fas fa-bell fa-lg text-light position-relative">
                    <!-- Notification count badge positioned on the bell icon -->
                    <span id="notification-count" class="badge badge-success position-absolute top-0 end-0 translate-middle p-1 rounded-circle">
                      0
                    </span>
                  </i>
                  <p>Notifications</p>
                </a>
              </li>


            <li class="nav-item">
              <a href="{{ route('pm.dashboard') }}">
                <i class="fas fa-file"></i>
                <p>Dashboard</p>
              
              </a>
            </li>
            <li class="nav-item">
              <a data-bs-toggle="collapse" href="#base">
                <i class="fas fa-layer-group"></i>
                <p>Products</p>
                <span class="caret"></span>
              </a>
              <div class="collapse" id="base">
                <ul class="nav nav-collapse">
                  <li>
                    <a href="{{ route('pm.products') }}">
                      <span class="sub-item">Active Products</span>
                      <span class="badge badge-success">Active</span>
                    </a>
                  </li>
                  <li>
                    <a href="{{ route('pm.inactiveproducts') }}">
                      <span class="sub-item">Stop Products</span>
                      <span class="badge badge-danger">Stop</span>
                    </a>
                  </li>
                </ul>
              </div>
            </li>
            <li class="nav-item">
              <a data-bs-toggle="collapse" href="#sidebarLayouts">
                <i class="fas fa-th-list"></i>
                <p>Orders</p>
                <span class="caret"></span>
              </a>
              <div class="collapse" id="sidebarLayouts">
                <ul class="nav nav-collapse">
                  <li><a href="{{ route('pm.orders') }}"><span class="sub-item">All Orders</span></a></li>
                  <li><a href="{{ route('pm.ordered') }}"><span class="sub-item">Ordered</span></a></li>
                  <li><a href="{{ route('pm.reviewed') }}"><span class="sub-item">Reviewed</span></a></li>
                  <li><a href="{{ route('pm.refunded') }}"><span class="sub-item">Refunded</span></a></li>
                  <li><a href="{{ route('pm.delivered') }}"><span class="sub-item">Delivered</span></a></li>
                  <li><a href="{{ route('pm.onhold') }}"><span class="sub-item">Onhold</span></a></li>
                  <li><a href="{{ route('pm.canceled') }}"><span class="sub-item">Canceled</span></a></li>
                </ul>
              </div>
            </li>
            <!--<li class="nav-item">-->
            <!--  <a href="widgets.html">-->
            <!--    <i class="fas fa-desktop"></i>-->
            <!--    <p>About</p>-->
            <!--    <span class="badge badge">  <i class="fas fa-arrow-left"></i></span>-->

            <!--  </a>-->
            <!--</li>-->
            
             <li class="nav-item">
                <a href="{{ route('about') }}">
                  <i class="fas fa-desktop"></i>
                    <p>About</p>
                   
                </a>
            </li>
            
               <li class="nav-item">
                <a href="{{ route('send-to-manager-form') }}">
                    <i class="fas fa-headset"></i>  <!-- You can use any icon here, like "fa-headset" for customer care -->
                    <p>Customer Care</p>
                   
                </a>
            </li>
            
            <li class="nav-item">
              <a href="{{route('logout')}}">
                <i class="fas fa-file"></i>
                <p>Logout</p>
                <span class="badge badge-danger">  <i class="fas fa-arrow-left"></i></span>

              </a>
            </li>
          </ul>
        </div>
      </div>
      
      
      
      
      
    </div>
    <!-- End Sidebar -->

    <div class="main-panel">
        <div class="main-header">
            <div class="main-header-logo">
                <div class="logo-header" data-background-color="dark">
                    <!-- Logo removed -->
                    <div class="nav-toggle">
                        <button class="btn btn-toggle toggle-sidebar">
                            <i class="gg-menu-right"></i>
                        </button>
                        <button class="btn btn-toggle sidenav-toggler">
                            <i class="gg-menu-left"></i>
                        </button>
                    </div>
                    <button class="topbar-toggler more">
                        <i class="gg-more-vertical-alt"></i>
                    </button>
                    <!-- Notification and Message Icons (mobile visibility) -->
                    <div class="header-icons">
                        <button class="notification-icon">
                            <i class="gg-notification"></i>
                        </button>
                        <button class="message-icon">
                            <i class="gg-message"></i>
                        </button>
                    </div>
                </div>
            </div>

            <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
                <div class="container-fluid">
                  <!-- Search Form (removed for mobile) -->
                  <div class="navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-flex align-items-center d-none d-lg-flex">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <button type="submit" class="btn btn-search pe-1">
                          <i class="fa fa-search search-icon"></i>
                        </button>
                      </div>
                      <input type="text" placeholder="Search ..." class="form-control" />
                    </div>
                  </div>

                  <!-- Right-aligned Icons and User Info -->
                  <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
                    <!-- Search Icon for Mobile (removed) -->

                    <!-- Messages Icon -->
                    <li class="nav-item topbar-icon">
                      <a class="nav-link" href="#">
                        <i class="fa fa-envelope"></i>
                      </a>
                    </li>

                    <!-- Notifications Icon -->
                    <li class="nav-item topbar-icon">
                      <a href="{{ route('notifications.pmshow') }}" class="nav-link">
                        <i class="fas fa-bell fa-lg text-dark"></i>
                        <span id="notification-count" class="badge bg-success notification-badge">0</span>
                      </a>
                    </li>

                    <!-- User Profile -->
                    <li class="nav-item topbar-user">
                      <a class="profile-pic" href="{{ route('profile') }}">
                        <div class="avatar-sm">
                          <img src="{{ asset('storage/img/profile.jpg') }}" alt="image profile" class="avatar-img rounded-circle" />
                        </div>
                        <span class="profile-username">
                          <span class="op-7">Hi,</span>
                          <span class="fw-bold">{{ Auth::user()->name }}</span>
                        </span>
                      </a>
                    </li>
                  </ul>
                </div>
            </nav>
        </div>

        <main class="container main-content">
            @yield('content')
        </main>
    </div>

  </div>

  <!-- Core JS Files -->
  <script src="{{ asset('assets/js/core/jquery-3.7.1.min.js') }}"></script>
  <script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
  <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>

  <!-- jQuery Scrollbar -->
  <script src="{{ asset('assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>

  <!-- Chart JS -->
  <script src="{{ asset('assets/js/plugin/chart.js/chart.min.js') }}"></script>

  <!-- jQuery Sparkline -->
  <script src="{{ asset('assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js') }}"></script>

  <!-- Chart Circle -->
  <script src="{{ asset('assets/js/plugin/chart-circle/circles.min.js') }}"></script>

  <!-- Datatables -->
  <script src="{{ asset('assets/js/plugin/datatables/datatables.min.js') }}"></script>

  <!-- Bootstrap Notify -->
  <script src="{{ asset('assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js') }}"></script>

  <!-- jQuery Vector Maps -->
  <script src="{{ asset('assets/js/plugin/jsvectormap/jsvectormap.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugin/jsvectormap/world.js') }}"></script>

  <!-- Sweet Alert -->
  <script src="{{ asset('assets/js/plugin/sweetalert/sweetalert.min.js') }}"></script>

  <!-- Kaiadmin JS -->
  <script src="{{ asset('assets/js/kaiadmin.min.js') }}"></script>

  <!-- Demo Scripts -->
  <script src="{{ asset('assets/js/setting-demo.js') }}"></script>
  {{-- <script src="{{ asset('assets/js/demo.js') }}"></script> --}}

  <!-- Close Sidebar on Outside Click -->
  <script>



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




    $(document).ready(function () {
      $(document).click(function (event) {
        if (!$(event.target).closest('.sidebar, .btn-toggle').length) {
          $('.sidebar').removeClass('active');
        }
      });

      $('.btn-toggle').click(function () {
        $('.sidebar').toggleClass('active');
      });
    });
  </script>
</body>
</html>
