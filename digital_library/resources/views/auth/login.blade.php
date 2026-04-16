

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thesis & Project Repository - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --black: #0b0b0b;
            --white: #ffffff;
            --blue: #1e73ff;
            --coffee: #6f4e37;
            --muted: #6c757d;
            --bg: #f4f7fb;
            --primary-gradient: linear-gradient(90deg, var(--black), rgba(30,115,255,0.10), var(--coffee));
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: var(--primary-gradient);
            color: var(--black);
            min-height: 100vh;
            padding: 20px;
        }

        /* Header Styles */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--black) !important;
        }

        .navbar-nav .nav-link {
            color: var(--muted) !important;
            font-weight: 500;
            padding: 8px 15px;
            border-radius: 6px;
            transition: all 0.3s;
            margin: 0 5px;
        }

        .navbar-nav .nav-link:hover {
            background: rgba(30,115,255,0.1);
            color: var(--blue) !important;
        }

        .navbar-nav .nav-link.active {
            background: rgba(30,115,255,0.15);
            color: var(--blue) !important;
        }

        /* Main Content */
        .main-content {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: calc(100vh - 100px);
        }

        /* Login Styles */
        .login-container {
            width: 100%;
            max-width: 450px;
        }

        .login-form {
            background: white;
            padding: 40px 30px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header h2 {
            color: var(--black);
            font-weight: 600;
            margin-bottom: 10px;
        }

        .login-header i {
            font-size: 2.5rem;
            color: var(--blue);
            margin-bottom: 15px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--muted);
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e6e9ef;
            border-radius: 6px;
            outline: none;
            transition: all 0.3s;
            font-size: 1rem;
        }

        .form-control:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(30,115,255,0.07);
        }

        .is-invalid {
            border-color: var(--coffee);
        }

        .is-invalid:focus {
            border-color: var(--coffee);
            box-shadow: 0 0 0 3px rgba(111,78,55,0.1);
        }

        .invalid-feedback {
            display: block;
            width: 100%;
            margin-top: 5px;
            font-size: 0.875rem;
            color: var(--coffee);
        }

        .form-check {
            margin-bottom: 20px;
        }

        .form-check-input {
            margin-right: 8px;
        }

        .form-check-label {
            color: var(--muted);
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            background: var(--primary-gradient);
            color: var(--coffee);
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            transition: all 0.3s;
            margin-bottom: 15px;
        }

        .login-btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        .login-links {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e8e8f0;
        }

        .login-links a {
            color: var(--blue);
            text-decoration: none;
            transition: color 0.3s;
        }

        .login-links a:hover {
            color: var(--coffee);
            text-decoration: underline;
        }

        /* Register Link in Header */
        .register-link {
            background: rgba(30,115,255,0.1);
            color: var(--blue) !important;
            border: 1px solid rgba(30,115,255,0.3);
        }

        .register-link:hover {
            background: rgba(30,115,255,0.15) !important;
            color: var(--blue) !important;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.3rem;
            }

            .navbar-nav .nav-link {
                padding: 6px 12px;
                margin: 2px 0;
            }

            .login-form {
                padding: 30px 20px;
            }

            .login-header h2 {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 15px;
            }

            .navbar {
                margin-bottom: 20px;
            }

            .login-form {
                padding: 25px 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Header -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ url('/') }}">
                {{-- <i class="fas fa-home me-2"></i>Asset Management --}}
                <i class="fa-solid fa-book-open"></i>
                    <span>Thesis & Project Repository</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <!-- Login Link - Active -->
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('login') }}">
                            <i class="fas fa-sign-in-alt me-1"></i>Login
                        </a>
                    </li>

                    <!-- Register Link -->
                    @if (Route::has('register'))
                    <li class="nav-item">
                        <a class="nav-link register-link" href="{{ route('register') }}">
                            <i class="fas fa-user-plus me-1"></i>Register
                        </a>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <div class="login-container">
            <div class="login-form">
                <div class="login-header">
                    <i class="fas fa-lock"></i>
                    <h2>{{ __('Login') }}</h2>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-group">
                        <label for="email">{{ __('Email Address') }}</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Enter your email address">

                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">{{ __('Password') }}</label>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Enter your password">

                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" required name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">
                            {{ __('Remember Me') }}
                        </label>
                    </div>

                    <button type="submit" class="login-btn">
                        <i class="fas fa-sign-in-alt me-2"></i>{{ __('Login') }}
                    </button>



                    <div class="login-links">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}">
                                {{ __('Forgot Your Password?') }}
                            </a>
                        @endif
                    </div>

                </form>


            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
