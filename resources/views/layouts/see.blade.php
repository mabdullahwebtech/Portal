<!DOCTYPE html>
<html lang="en">
<head>
        <link rel="icon" href="data:,">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-5735621868914818"
     crossorigin="anonymous"></script>
    
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>Products</title>
  <!--<link rel="icon" href="{{ asset('assets/img/star-icon.png') }}" sizes="48x48" type="image/png" />-->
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
        font-size: 22px;
        cursor: pointer;
        transition: transform 0.2s ease-in-out;
        margin-right: 20px;
    }

    i.fas.fa-bell:hover {
        transform: scale(1.1);
    }

    .main-content {
        margin-top: 100px;
    }
    
    /* New styles for the sidebar toggle and buttons */
    .sidebar-toggle-btn {
        position: fixed;
        top: 20px;
        left: 20px;
        z-index: 1000;
        background: #fff;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .sidebar-toggle-btn:hover {
        transform: scale(1.1);
    }
    
    .sidebar {
        transition: all 0.3s ease;
    }
    
    .sidebar.active {
        transform: translateX(0);
    }
    
    /* Enhanced button styles */
    .nav-item .btn {
        width: 100%;
        padding: 12px 15px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        display: flex;
        align-items: center;
        justify-content: flex-start;
        margin: 8px 0;
    }
    
    .nav-item .btn i {
        margin-right: 10px;
        font-size: 18px;
    }
    
    .nav-item .btn-success {
        background: linear-gradient(135deg, #2ecc71, #27ae60);
        border: none;
    }
    
    .nav-item .btn-danger {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        border: none;
    }
    
    .nav-item .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }
    
    /* Mobile responsive adjustments */
    @media (max-width: 991px) {
        .sidebar:not(.active) {
            transform: translateX(-100%);
        }
        
        .sidebar.active {
            width: 250px;
            z-index: 999;
            box-shadow: 5px 0 15px rgba(0,0,0,0.1);
        }
        
        .main-content {
            margin-top: 80px;
        }
    }
  </style>
  
  <!-- CSS Files -->
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/plugins.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/kaiadmin.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />
</head>
<body>
  <div class="wrapper">
    <!-- Sidebar Toggle Button (dots) -->
    <div class="sidebar-toggle-btn">
        <i class="gg-more-vertical-alt"></i>
    </div>
    
    <!-- Sidebar -->
    <div class="sidebar" data-background-color="light">
      <div class="sidebar-logo">
       <div class="logo-header" style="background-color: black; padding: 10px;">
    <a href="{{ asset('index.html') }}" class="logo">
        <h1 style="color: white; margin: 0;">
            Influencers
        </h1>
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
        <ul class="nav">
          <li class="nav-item">
    <a href="{{ url('seeproducts') }}" class="btn btn-success d-flex align-items-center gap-2">
        <i class="fas fa-box"></i> Active Products
    </a>
</li>
<li class="nav-item">
    <a href="{{ url('stopproducts') }}" class="btn btn-danger d-flex align-items-center gap-2">
        <i class="fas fa-ban"></i> Stop Products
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
                   

                    <!-- Notifications Icon -->
                   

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
      // Toggle sidebar when clicking the dots button
      $('.sidebar-toggle-btn, .topbar-toggler.more').click(function () {
        $('.sidebar').toggleClass('active');
      });
      
      // Toggle sidebar when clicking the menu buttons
      $('.btn-toggle').click(function () {
        $('.sidebar').toggleClass('active');
      });

      // Close sidebar when clicking outside
      $(document).click(function (event) {
        if (!$(event.target).closest('.sidebar, .sidebar-toggle-btn, .btn-toggle, .topbar-toggler').length) {
          $('.sidebar').removeClass('active');
        }
      });
    });
  </script>
</body>
</html>