<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login | KOPIM</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('vendor/adminlte/dist/img/logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            background:
                radial-gradient(circle at top left, rgba(20, 184, 166, 0.22), transparent 45%),
                radial-gradient(circle at bottom right, rgba(21, 128, 61, 0.18), transparent 45%),
                linear-gradient(135deg, #0b2f2c 0%, #0f4c45 50%, #134e4a 100%);
            font-family: "Segoe UI", -apple-system, BlinkMacSystemFont, sans-serif;
        }

        .login-card {
            background: #ffffff;
            border-radius: 1.15rem;
            width: 100%;
            max-width: 420px;
            padding: 2.5rem 2.25rem;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.28);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }

        .brand-logo {
            width: 78px;
            height: 78px;
            object-fit: contain;
            padding: 6px;
            background: #f0fdfa;
            border: 1px solid #ccfbf1;
            border-radius: 1rem;
            box-shadow: 0 6px 18px rgba(15, 118, 110, 0.12);
        }

        .brand-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: 0.04em;
            margin-top: 1rem;
            margin-bottom: 0.2rem;
        }

        .brand-subtitle {
            font-size: 0.86rem;
            color: #64748b;
            margin-bottom: 1.75rem;
        }

        .form-label {
            font-size: 0.84rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.35rem;
        }

        .input-group-text {
            background-color: #f8fafc;
            border-color: #cbd5e1;
            color: #0f766e;
        }

        .form-control {
            border-color: #cbd5e1;
            padding: 0.65rem 0.85rem;
            font-size: 0.94rem;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.2rem rgba(20, 184, 166, 0.2);
            border-color: #0f766e;
        }

        .btn-login {
            background: linear-gradient(135deg, #0f766e 0%, #0d9488 100%);
            border: none;
            color: #ffffff;
            padding: 0.72rem;
            font-weight: 600;
            border-radius: 0.55rem;
            box-shadow: 0 8px 18px rgba(15, 118, 110, 0.26);
            transition: transform 0.12s ease, box-shadow 0.12s ease;
        }

        .btn-login:hover,
        .btn-login:focus {
            background: linear-gradient(135deg, #115e59 0%, #0f766e 100%);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(15, 118, 110, 0.34);
        }

        .btn-login:disabled {
            opacity: 0.75;
            transform: none;
        }

        .toggle-password {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-left: none;
            color: #64748b;
        }

        .toggle-password:hover {
            color: #0f766e;
        }

        .login-footer {
            margin-top: 1.5rem;
            padding-top: 1rem;
            border-top: 1px solid #f1f5f9;
            font-size: 0.78rem;
            color: #94a3b8;
        }
    </style>
</head>

<body>
    <div class="login-card">
        <div class="text-center">
            <img src="{{ asset('vendor/adminlte/dist/img/logo.png') }}" alt="Logo KOPIM" class="brand-logo">
            <div class="brand-title">KOPIM</div>
            <div class="brand-subtitle">Koperasi Konsumen Insan Mandiri Jaya</div>
        </div>

        <div id="error"></div>
        @if (Session::has('alert'))
            <div class="alert alert-danger py-2 small">
                <i class="bi bi-exclamation-circle me-1"></i> {{ Session::get('alert') }}
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}" id="login">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                    <input type="email" class="form-control" id="email" name="email" required
                        autocomplete="username" placeholder="nama@email.com" autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" class="form-control" id="password" name="password" required
                        autocomplete="current-password" placeholder="Masukkan password">
                    <button type="button" class="btn toggle-password" id="togglePassword"
                        aria-label="Tampilkan password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                <label class="form-check-label small text-secondary" for="remember">
                    Ingat saya
                </label>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-login" id="btn-login">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                </button>
            </div>
        </form>

        <div class="login-footer text-center">
            &copy; 2025-{{ date('Y') }} KOPIM &middot; <a href="{{ route('privacy') }}"
                class="text-decoration-none" style="color:#0f766e;">Kebijakan Privasi</a>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('js/login.js') }}"></script>
</body>

</html>
