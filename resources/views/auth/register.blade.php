<!DOCTYPE html>
<html lang="en">

<head>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-5735621868914818"
     crossorigin="anonymous"></script>
         <link rel="icon" href="data:,">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--<link rel="icon" href="{{ asset('amazon.png') }}" sizes="48x48" type="image/png" />-->
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

    <style>
        :root {
            --primary: #FF9900;
            --secondary: #146EB4;
            --dark: #232F3E;
            --light: #F2F2F2;
        }
        
        body {
            background: linear-gradient(135deg, var(--dark), var(--secondary));
            font-family: 'Poppins', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }

        /* Registration Container */
        .register-container {
            max-width: 450px;
            background-color: white;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0px 15px 35px rgba(0, 0, 0, 0.2);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }

        .register-container:hover {
            transform: translateY(-5px);
            box-shadow: 0px 20px 40px rgba(0, 0, 0, 0.3);
        }

        .register-container:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--primary);
        }

        h2 {
            text-align: center;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 30px;
            position: relative;
        }

        h2:after {
            content: '';
            position: absolute;
            width: 50px;
            height: 3px;
            background: var(--primary);
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
        }

        /* Input Fields */
        .form-group {
            position: relative;
            margin-bottom: 25px;
        }

        .form-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--secondary);
            transition: all 0.3s;
        }

        .form-control {
            border-radius: 8px;
            padding-left: 45px;
            height: 50px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s;
        }

        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(255, 153, 0, 0.2);
            border-color: var(--primary);
        }

        .form-control:focus + i {
            color: var(--primary);
        }

        /* Register Button */
        .btn-custom {
            background: var(--primary);
            color: white;
            font-weight: 600;
            border-radius: 8px;
            padding: 12px;
            width: 100%;
            border: none;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .btn-custom:hover {
            background: #e68a00;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(255, 153, 0, 0.4);
        }

        .btn-custom:active {
            transform: translateY(-1px);
        }

        .btn-custom:after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 5px;
            height: 5px;
            background: rgba(255, 255, 255, 0.5);
            opacity: 0;
            border-radius: 100%;
            transform: scale(1, 1) translate(-50%);
            transform-origin: 50% 50%;
        }

        .btn-custom:focus:not(:active)::after {
            animation: ripple 1s ease-out;
        }

        @keyframes ripple {
            0% {
                transform: scale(0, 0);
                opacity: 0.5;
            }
            100% {
                transform: scale(20, 20);
                opacity: 0;
            }
        }

        /* User Guide Button */
        .guide-btn {
            display: block;
            width: 100%;
            text-align: center;
            background: var(--secondary);
            color: white;
            padding: 10px;
            border-radius: 8px;
            margin-top: 20px;
            font-weight: 500;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .guide-btn:hover {
            background: #0d5a9a;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(20, 110, 180, 0.4);
        }

        .guide-btn i {
            margin-left: 5px;
            transition: all 0.3s;
        }

        .guide-btn:hover i {
            transform: translateX(3px);
        }

        /* Login Redirect */
        .text-center {
            margin-top: 25px;
            font-size: 14px;
            color: #666;
        }

        .text-center a {
            color: var(--secondary);
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
        }

        .text-center a:hover {
            color: var(--primary);
            text-decoration: underline;
        }

        /* Benefits Section */
        .benefits {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px dashed #ddd;
        }

        .benefit-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            color: #555;
        }

        .benefit-item i {
            color: var(--primary);
            margin-right: 10px;
            font-size: 1.1rem;
        }

        /* Animation Classes */
        .animate-delay-1 {
            animation-delay: 0.2s;
        }
        
        .animate-delay-2 {
            animation-delay: 0.4s;
        }
        
        .animate-delay-3 {
            animation-delay: 0.6s;
        }
    </style>
</head>

<body>
    <div class="register-container animate__animated animate__fadeInUp">
        <h2>Create Your Account</h2>
        <form action="{{ route('register') }}" method="POST">
            @csrf

            <!-- Name -->
            <div class="form-group animate__animated animate__fadeIn animate-delay-1">
                <i class="fas fa-user"></i>
                <input type="text" name="name" id="name" class="form-control" placeholder="Full Name" required>
            </div>
<input type="hidden" name="referral_id" value="{{ $referral_id }}">
            <!-- Email -->
            <div class="form-group animate__animated animate__fadeIn animate-delay-2">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" id="email" class="form-control" placeholder="Email Address" required>
            </div>

            <!-- Password -->
            <div class="form-group animate__animated animate__fadeIn animate-delay-3">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
            </div>

            <!-- Confirm Password -->
            <div class="form-group animate__animated animate__fadeIn animate-delay-3">
                <i class="fas fa-lock"></i>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Confirm Password" required>
            </div>

            <!-- Hidden Role -->
            <input type="hidden" name="role" value="user">

            <!-- Register Button -->
            <button type="submit" class="btn-custom animate__animated animate__fadeIn animate-delay-3">
                Sign Up Now
            </button>

            <!-- User Guide Button -->
            <a href="#guide" class="guide-btn animate__animated animate__fadeIn animate-delay-3">
                How It Works <i class="fas fa-arrow-right"></i>
            </a>
        </form>

        <div class="benefits animate__animated animate__fadeIn animate-delay-3">
           
            <div class="benefit-item">
                <i class="fas fa-check-circle"></i>
                <span>Products from all categories - electronics, home, beauty & more</span>
            </div>
        </div>

        <div class="text-center animate__animated animate__fadeIn animate-delay-3">
            <p>Already have an account? <a href="{{ route('login') }}">Login here</a></p>
        </div>
    </div>

    <script>
        // Ripple effect for buttons
        document.querySelectorAll('.btn-custom').forEach(button => {
            button.addEventListener('click', function(e) {
                let x = e.clientX - e.target.getBoundingClientRect().left;
                let y = e.clientY - e.target.getBoundingClientRect().top;
                
                let ripples = document.createElement('span');
                ripples.style.left = x + 'px';
                ripples.style.top = y + 'px';
                this.appendChild(ripples);
                
                setTimeout(() => {
                    ripples.remove();
                }, 1000);
            });
        });
    </script>
</body>

</html>