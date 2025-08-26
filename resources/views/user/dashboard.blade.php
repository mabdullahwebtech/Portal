<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>User Profile - Blog Style</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f9f9f9;
        }

        .navbar {
            background-color: #007bff;
        }

        .navbar-brand, .nav-link {
            color: white !important;
        }

        .container {
            max-width: 900px;
            margin-top: 50px;
            background-color: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
        }

        .profile-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .profile-header h1 {
            font-size: 2.5rem;
            color: #007bff;
        }

        .profile-header p {
            font-size: 1.2rem;
            color: #555;
        }

        .promotion-message {
            background-color: #f0f8ff;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            margin-top: 50px;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.1);
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        .promotion-message h2 {
            font-size: 1.25rem;
            font-weight: bold;
            color: #333;
            width: 90%;
            margin: 0 auto;
            line-height: 1.6;
        }

        .btn-logout {
            background-color: #f44336;
            color: white;
            border-radius: 5px;
            padding: 10px 15px;
            text-decoration: none;
        }

        .btn-logout:hover {
            background-color: #d32f2f;
        }

        .contact-section {
            text-align: center;
            margin-top: 50px;
        }

        .contact-section a {
            text-decoration: none;
            background-color: #007bff;
            color: white;
            padding: 12px 25px;
            font-size: 1rem;
            border-radius: 5px;
            margin-top: 20px;
        }

        .contact-section a:hover {
            background-color: #0056b3;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            font-size: 1rem;
            color: #555;
        }

        @media (max-width: 768px) {
            .container {
                margin-top: 30px;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">My Blog</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn-logout">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Profile Section -->
    <div class="container">
        <div class="profile-header">
            <h1>Welcome, {{ auth()->user()->name }}</h1>
        
        </div>
    </div>

    <!-- Promotion Message -->
    <div class="promotion-message">
        <h2>


            This website promotes products
            <br>
        

            
            <br>
            
         If you are interested, contact us for
            verification and approval.
            <br>
            <br>
            <br>

            <br>


<h4>
    Email: mabdullah.webtech@gmail.com <br>
    Phone:+923276334557
</h4>


        </h2>
    </div>

    <!-- Contact Section -->
    <div id="contact" class="contact-section">
        <h3>Contact Us</h3>
        <p>If you have any questions or need assistance, feel free to contact us!</p>
        <a href="mailto:mabdullah.webtech@gmail.com">Email Us</a>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>&copy; 2025 My Blog. All Rights Reserved.</p>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
