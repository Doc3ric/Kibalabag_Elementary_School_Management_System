<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Login') — Kibalabag PTA Fee Management</title>
    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --secondary: #0d9488;
            --text-main: #1e293b;
            --text-muted: #64748b;
        }

        body {
            font-family: 'Outfit', sans-serif;
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.7) 0%, rgba(30, 27, 75, 0.7) 100%),
                url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1000px;
            display: flex;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.2);
            overflow: hidden;
        }

        /* Left Side: Branding */
        .brand-section {
            flex: 1;
            padding: 4rem;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.4) 0%, rgba(67, 56, 202, 0.1) 100%);
        }

        .brand-title {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 1rem;
            line-height: 1.1;
            letter-spacing: -0.02em;
            text-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .brand-subtitle {
            font-size: 1.15rem;
            font-weight: 300;
            opacity: 0.9;
            line-height: 1.6;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        /* Right Side: Form */
        .form-section {
            width: 450px;
            background: rgba(255, 255, 255, 0.95);
            padding: 3.5rem 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .school-logo {
            height: 110px;
            width: auto;
            margin: 0 auto 1.5rem;
            display: block;
            filter: drop-shadow(0 8px 16px rgba(0, 0, 0, 0.15));
            transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .school-logo:hover {
            transform: scale(1.08) rotate(-2deg);
        }

        .form-title {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--text-main);
            margin-bottom: 0.2rem;
            text-align: center;
            letter-spacing: -0.02em;
        }

        .form-subtitle {
            font-size: 0.95rem;
            color: var(--text-muted);
            margin-bottom: 2rem;
            text-align: center;
            font-weight: 400;
        }

        .form-floating>label {
            padding: 1rem 1.2rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .form-control {
            border-radius: 14px;
            border: 1.5px solid #e2e8f0;
            padding: 1rem 1.2rem;
            font-size: 1rem;
            transition: all 0.2s ease;
            background: #f8fafc;
            height: calc(3.5rem + 2px);
            line-height: 1.25;
        }

        .form-control:focus {
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.15);
        }

        .form-floating>.form-control:focus~label,
        .form-floating>.form-control:not(:placeholder-shown)~label {
            color: var(--primary);
            transform: scale(0.85) translateY(-0.75rem) translateX(0.15rem);
        }

        .btn-login {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-hover) 100%);
            border: none;
            color: white;
            font-weight: 600;
            border-radius: 14px;
            padding: 1rem;
            font-size: 1.05rem;
            width: 100%;
            transition: all 0.3s ease;
            margin-top: 1rem;
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.3);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(79, 70, 229, 0.4);
            color: white;
        }

        .btn-login:active {
            transform: translateY(0);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        .form-check-input {
            width: 1.1em;
            height: 1.1em;
            margin-top: 0.15em;
            border-color: #cbd5e1;
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .form-check-label {
            cursor: pointer;
            font-size: 0.9rem;
            color: #475569;
            font-weight: 500;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .brand-section {
                display: none;
            }

            .form-section {
                width: 100%;
                padding: 3rem 2rem;
                border-radius: 24px;
            }

            .login-wrapper {
                max-width: 450px;
            }
        }
    </style>
</head>

<body>

    <div class="login-wrapper">
        <!-- Left Side: Branding -->
        <div class="brand-section">
            <div class="brand-title">Kibalabag<br>Elementary<br>School</div>
            <div class="brand-subtitle">Streamlining PTA Fee Collections & Management for a stronger, more connected
                educational community.</div>
        </div>

        <!-- Right Side: Login -->
        <div class="form-section">
            <img src="{{ asset('images/logo.png') }}" alt="School Logo" class="school-logo"
                onerror="this.style.display='none';">

            <h2 class="form-title">Welcome Back</h2>
            <p class="form-subtitle">Sign in to your account</p>

            @if($errors->any())
                <div class="alert alert-danger py-2 mb-4 d-flex align-items-center"
                    style="font-size:0.85rem; border-radius:12px; border:none; background:#fee2e2; color:#b91c1c; font-weight: 500;">
                    <i class="bi bi-exclamation-circle-fill me-2 fs-5"></i>
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-floating mb-3">
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                        id="emailInput" placeholder="name@example.com" value="{{ old('email') }}" required autofocus
                        autocomplete="username">
                    <label for="emailInput">Email Address</label>
                    @error('email')
                        <div class="invalid-feedback mt-1 ps-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-floating mb-4">
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                        id="passwordInput" placeholder="Password" required autocomplete="current-password">
                    <label for="passwordInput">Password</label>
                    @error('password')
                        <div class="invalid-feedback mt-1 ps-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex align-items-center justify-content-between mb-4 px-1">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">
                            Remember me
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-login">
                    Sign In
                </button>
            </form>

            <div class="mt-4 text-center" style="font-size: 0.75rem; color: #94a3b8; font-weight: 500;">
                Kibalabag PTA Fee Management &copy; {{ date('Y') }}
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>