<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Login - Manajemen Toko</title>
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <meta name="msapplication-TileColor" content="#206bc4" />
    <meta name="theme-color" content="#206bc4" />
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="mobile-web-app-capable" content="yes" />
    <meta name="HandheldFriendly" content="True" />
    <meta name="MobileOptimized" content="320" />
    <meta name="robots" content="noindex,nofollow,noarchive" />
    <link rel="icon" href="{{ asset('icon.png') }}" type="image/x-icon" />
    <link rel="shortcut icon" href="{{ asset('icon.png') }}" type="image/x-icon" />
    <!-- Tabler Core -->
    <link href="{{ asset('dist/css/tabler.min.css') }}" rel="stylesheet" />
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #206bc4 0%, #68a4ff 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.2);
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.95);
            padding: 2.5rem 2rem 2rem 2rem;
            max-width: 400px;
            margin: auto;
        }

        .login-logo {
            display: flex;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .login-logo img {
            width: 64px;
            height: 64px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(32, 107, 196, 0.15);
        }

        .login-title {
            font-weight: 700;
            color: #206bc4;
            letter-spacing: 1px;
        }

        .form-label {
            font-weight: 500;
        }

        .btn-primary {
            background: linear-gradient(90deg, #206bc4 60%, #68a4ff 100%);
            border: none;
        }

        .btn-primary:hover {
            background: linear-gradient(90deg, #68a4ff 0%, #206bc4 100%);
        }
    </style>
</head>

<body>
    <div class="flex-fill d-flex flex-column justify-content-center align-items-center" style="min-height:100vh;">
        <div class="login-card">
            <div class="login-logo">
                <img src="{{ asset('icon.png') }}" alt="Logo">
            </div>
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <h3 class="text-center mb-4 login-title">
                    Login
                </h3>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                        placeholder="Masukan email anda" name="email">
                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Kata Sandi</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                        placeholder="Masukan kata sandi anda" name="password">
                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="form-footer mt-4">
                    <button type="submit" class="btn btn-primary w-100">Masuk</button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
