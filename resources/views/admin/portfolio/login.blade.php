<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
    <title>Login Admin - Kontraktor</title>
    <link href="{{ asset('template-admin/css/styles.css') }}" rel="stylesheet"/>
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            background: #1a1a2e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .login-wrapper {
            width: 100%;
            max-width: 420px;
            padding: 2rem;
        }
        .brand {
            text-align: center;
            margin-bottom: 2rem;
        }
        .brand-icon {
            width: 56px;
            height: 56px;
            background: #e67e22;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }
        .brand-icon i { color: #fff; font-size: 24px; }
        .brand h1 {
            color: #ffffff;
            font-size: 22px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .brand p {
            color: #8892a4;
            font-size: 14px;
            margin-top: 4px;
        }
        .card {
            background: #ffffff;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .card h2 {
            font-size: 18px;
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 4px;
        }
        .card .subtitle {
            font-size: 13px;
            color: #8892a4;
            margin-bottom: 1.5rem;
        }
        .alert-error {
            background: #fff0f0;
            border: 1px solid #fcc;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13px;
            color: #c0392b;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .form-group { margin-bottom: 1.1rem; }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #4a5568;
            margin-bottom: 6px;
        }
        .input-wrapper {
            position: relative;
        }
        .input-wrapper i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            font-size: 14px;
        }
        .form-control {
            width: 100%;
            height: 44px;
            padding: 0 14px 0 38px;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            color: #1a1a2e;
            background: #f8fafc;
            transition: border-color 0.2s, background 0.2s;
            outline: none;
        }
        .form-control:focus {
            border-color: #e67e22;
            background: #fff;
        }
        .form-control.is-invalid { border-color: #e53e3e; }
        .btn-login {
            width: 100%;
            height: 46px;
            background: #e67e22;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 0.5rem;
            transition: background 0.2s, transform 0.1s;
            letter-spacing: 0.3px;
        }
        .btn-login:hover { background: #cf6d17; }
        .btn-login:active { transform: scale(0.98); }
        .divider {
            border: none;
            border-top: 1px solid #e2e8f0;
            margin: 1.5rem 0 1rem;
        }
        .back-link {
            text-align: center;
            font-size: 13px;
            color: #8892a4;
        }
        .back-link a {
            color: #e67e22;
            text-decoration: none;
            font-weight: 500;
        }
        .back-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
        <div class="card">
            <h2>Selamat Datang</h2>
            <p class="subtitle">Masuk untuk mengelola portofolio proyek</p>

            @if($errors->has('login'))
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ $errors->first('login') }}
                </div>
            @endif

            <form action="{{ route('admin.login.post') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-wrapper">
                        <i class="fas fa-user"></i>
                        <input class="form-control {{ $errors->has('username') ? 'is-invalid' : '' }}"
                               type="text" name="username" id="username"
                               value="{{ old('username') }}"
                               placeholder="Masukkan username" autocomplete="off" required/>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock"></i>
                        <input class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                               type="password" name="password" id="password"
                               placeholder="Masukkan password" required/>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i> Masuk
                </button>
            </form>

            <hr class="divider">
            <p class="back-link">
                <a href="{{ route('publik.index') }}">
                    <i class="fas fa-arrow-left"></i> Kembali ke Website
                </a>
            </p>
        </div>
    </div>
</body>
</html>