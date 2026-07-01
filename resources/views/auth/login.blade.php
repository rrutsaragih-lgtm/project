<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Absensi Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .login-card {
            background: #fff;
            border-radius: 25px;
            box-shadow: 0 15px 50px rgba(0,0,0,0.3);
            padding: 40px 35px;
            max-width: 420px;
            width: 100%;
            animation: fadeIn 0.8s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .login-card .logo {
            text-align: center;
            margin-bottom: 25px;
        }
        .login-card .logo i {
            font-size: 60px;
            color: #2a5298;
            background: #eef3ff;
            padding: 20px;
            border-radius: 50%;
            box-shadow: 0 5px 15px rgba(42,82,152,0.2);
        }
        .login-card h4 {
            font-weight: 700;
            color: #1e3c72;
            margin-bottom: 5px;
        }
        .login-card p {
            color: #6c757d;
            font-size: 0.95rem;
        }
        .login-card .form-control {
            border-radius: 30px;
            padding: 12px 20px;
            border: 1px solid #e0e6ed;
            font-size: 0.95rem;
            transition: 0.3s;
        }
        .login-card .form-control:focus {
            border-color: #2a5298;
            box-shadow: 0 0 0 0.25rem rgba(42,82,152,0.15);
        }
        .login-card .btn-login {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            border: none;
            border-radius: 30px;
            padding: 12px;
            font-weight: 600;
            color: #fff;
            transition: 0.3s;
            width: 100%;
        }
        .login-card .btn-login:hover {
            transform: scale(1.02);
            box-shadow: 0 5px 20px rgba(42,82,152,0.4);
        }
        .login-card .form-check-label {
            font-size: 0.9rem;
            color: #555;
        }
        .login-card .alert {
            border-radius: 30px;
            font-size: 0.9rem;
        }
        .login-card .text-muted a {
            color: #2a5298;
            text-decoration: none;
            font-weight: 500;
        }
        .login-card .text-muted a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="logo">
            <i class="fas fa-chalkboard-teacher"></i>
        </div>
        <h4 class="text-center">Sistem Absensi Guru</h4>
        <p class="text-center">Silakan login dengan username dan password</p>

        @if ($errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i> {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label for="username" class="form-label fw-semibold">Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-0"><i class="fas fa-user text-secondary"></i></span>
                    <input type="text" class="form-control @error('username') is-invalid @enderror" 
                           id="username" name="username" value="{{ old('username') }}" required autofocus>
                </div>
                @error('username')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-0"><i class="fas fa-lock text-secondary"></i></span>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                           id="password" name="password" required>
                </div>
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label" for="remember">Ingat saya</label>
            </div>
            <button type="submit" class="btn btn-login">
                <i class="fas fa-sign-in-alt me-2"></i> Login
            </button>
        </form>

        <div class="mt-3 text-center text-muted small">
            <i class="fas fa-shield-alt me-1"></i> Sistem aman & terenkripsi
        </div>
    </div>
</body>
</html>