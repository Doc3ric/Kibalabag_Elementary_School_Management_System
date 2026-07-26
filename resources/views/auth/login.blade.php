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
            --primary: #0C447C;
            --primary-light: #E6F1FB;
            --primary-dark: #042C53;
            --accent: #F59E0B;
            --accent-light: #FEF3C7;
            --text-main: #1e293b;
            --text-muted: #64748b;
        }

        body {
            font-family: 'Outfit', sans-serif;
            margin: 0;
            min-height: 100vh;
            background-color: #f0f4f8; /* Soft blue-gray tint to tie into brand */
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .login-wrapper {
            width: 100%;
            max-width: 900px;
            display: flex;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            min-height: 550px;
        }

        /* Left Side: Branding */
        .brand-section {
            flex: 1.1;
            padding: 4rem;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background-color: var(--primary);
            position: relative;
        }

        .brand-logo-left {
            width: 72px;
            height: auto;
            margin-bottom: 2rem;
            display: block;
        }

        .brand-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 0.25rem;
            line-height: 1.2;
            color: #ffffff;
        }

        .brand-subtitle {
            font-size: 13px;
            font-weight: 500;
            color: #93c5fd;
            margin-bottom: 1.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .brand-desc {
            font-size: 13px;
            font-weight: 300;
            color: #bfdbfe;
            line-height: 1.6;
            margin-bottom: 2.5rem;
            max-width: 90%;
        }

        .brand-accent-pills {
            display: flex;
            gap: 6px;
        }

        .pill {
            height: 6px;
            border-radius: 4px;
        }

        .pill-gold {
            width: 24px;
            background-color: var(--accent);
        }

        .pill-blue {
            width: 24px;
            background-color: #60a5fa;
            opacity: 0.6;
        }

        /* Right Side: Form */
        .form-section {
            flex: 1;
            padding: 3.5rem 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #ffffff;
        }

        .logo-circle {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            background: #f8fafc;
        }

        .school-logo-right {
            width: 56px;
            height: auto;
            display: block;
        }

        .form-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 0.2rem;
            text-align: center;
        }

        .form-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 2rem;
            text-align: center;
            font-weight: 400;
        }

        .form-floating>label {
            padding: 1rem 1.2rem;
            color: var(--text-muted);
            font-weight: 400;
            font-size: 14px;
        }

        .form-control {
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            padding: 1rem 1.2rem;
            font-size: 14px;
            transition: all 0.2s ease;
            background: #ffffff;
            height: calc(3.5rem + 2px);
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-light);
        }

        .form-floating>.form-control:focus~label,
        .form-floating>.form-control:not(:placeholder-shown)~label {
            color: var(--primary);
            transform: scale(0.85) translateY(-0.75rem) translateX(0.15rem);
            font-weight: 500;
        }

        .btn-login {
            background-color: var(--primary);
            border: none;
            color: white;
            font-weight: 500;
            border-radius: 10px;
            padding: 0.8rem;
            font-size: 14px;
            width: 100%;
            transition: all 0.2s ease;
            margin-top: 0.5rem;
        }

        .btn-login:hover {
            background-color: var(--primary-dark);
            color: white;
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
            font-size: 13px;
            color: var(--text-muted);
            font-weight: 400;
        }
        
        .forgot-link {
            font-size: 13px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }
        
        .forgot-link:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .login-wrapper {
                flex-direction: column;
                max-width: 450px;
                min-height: auto;
            }

            .brand-section {
                padding: 3rem 2rem;
                align-items: center;
                text-align: center;
            }

            .brand-desc {
                margin-left: auto;
                margin-right: auto;
            }
            
            .brand-accent-pills {
                justify-content: center;
            }

            .form-section {
                padding: 3rem 2rem;
            }
        }
    </style>
</head>

<body>

    <div class="login-wrapper">
        <!-- Left Side: Branding -->
        <div class="brand-section">
            <img src="{{ asset('images/logo.png') }}" alt="Kibalabag Integrated School seal" class="brand-logo-left" onerror="this.style.display='none';">
            
            <div class="brand-title">Kibalabag Integrated School</div>
            <div class="brand-subtitle">PTA Fee Management System</div>
            <div class="brand-desc">
                Streamlining PTA fee collection and reporting for a stronger school community.
            </div>
            
            <div class="brand-accent-pills">
                <div class="pill pill-gold"></div>
                <div class="pill pill-blue"></div>
                <div class="pill pill-blue"></div>
            </div>
        </div>

        <!-- Right Side: Login -->
        <div class="form-section">
            <div class="logo-circle">
                <img src="{{ asset('images/logo.png') }}" alt="School Logo" class="school-logo-right"
                    onerror="this.style.display='none';">
            </div>

            <h2 class="form-title">Welcome back</h2>
            <p class="form-subtitle">Sign in to your account</p>

            @if($errors->any())
                <div class="alert alert-danger py-2 mb-4 d-flex align-items-center"
                    style="font-size:13px; border-radius:8px; border:none; background:#fee2e2; color:#b91c1c; font-weight: 500;">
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
                        <div class="invalid-feedback mt-1 ps-1" style="font-size: 12px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-floating mb-4">
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                        id="passwordInput" placeholder="Password" required autocomplete="current-password">
                    <label for="passwordInput">Password</label>
                    @error('password')
                        <div class="invalid-feedback mt-1 ps-1" style="font-size: 12px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex align-items-center justify-content-between mb-4 px-1">
                    <div class="form-check m-0">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">
                            Remember me
                        </label>
                    </div>
                    <a href="#" class="forgot-link" onclick="alert('Password reset functionality is coming soon.'); return false;" title="Coming soon">Forgot password?</a>
                </div>

                <button type="submit" class="btn btn-login">
                    Sign in
                </button>
            </form>

            <div class="mt-4 text-center" style="font-size: 12px; color: var(--text-muted);">
                Kibalabag PTA fee management &copy; 2026
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>