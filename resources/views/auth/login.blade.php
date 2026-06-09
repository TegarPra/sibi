<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIBI Recognition</title>

    {{-- Google Material Icons --}}
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0d47a1, #6a1b9a);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 24px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
            animation: fadeSlide 0.8s ease forwards;
        }

        @keyframes fadeSlide {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo-box {
            width: 110px;
            height: 110px;
            margin: 0 auto 30px;
            border-radius: 50%;
            background: linear-gradient(
                135deg,
                rgba(255, 255, 255, 0.22),
                rgba(255, 255, 255, 0.08)
            );
            border: 2px solid rgba(255, 255, 255, 0.3);
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
        }

        .logo-box .material-symbols-rounded {
            color: white;
            font-size: 58px;
        }

        .title {
            text-align: center;
            color: white;
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .subtitle {
            width: fit-content;
            margin: 0 auto 40px;
            padding: 7px 18px;
            border-radius: 30px;
            background: rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.75);
            font-size: 16px;
            letter-spacing: 1.2px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .input-box {
            width: 100%;
            min-height: 58px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.22);
            display: flex;
            align-items: center;
            padding: 0 14px;
        }

        .input-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.15);
            display: flex;
            justify-content: center;
            align-items: center;
            margin-right: 12px;
            flex-shrink: 0;
        }

        .input-icon .material-symbols-rounded {
            color: rgba(255, 255, 255, 0.75);
            font-size: 22px;
        }

        .input-box input {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            color: white;
            font-size: 15px;
            padding: 18px 0;
        }

        .input-box input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .toggle-password {
            background: none;
            border: none;
            outline: none;
            color: rgba(255, 255, 255, 0.75);
            cursor: pointer;
            display: flex;
            align-items: center;
            margin-left: 8px;
        }

        .toggle-password .material-symbols-rounded {
            font-size: 22px;
        }

        .login-button {
            width: 100%;
            height: 56px;
            border: none;
            border-radius: 18px;
            background: white;
            color: #0d47a1;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.22);
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            transition: 0.2s ease;
            margin-top: 30px;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.28);
        }

        .login-button:active {
            transform: scale(0.98);
        }

        .register-row {
            margin-top: 24px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: rgba(255, 255, 255, 0.7);
            font-size: 15px;
        }

        .register-link {
            margin-left: 6px;
            padding: 7px 14px;
            border-radius: 20px;
            background: linear-gradient(
                135deg,
                rgba(255, 255, 255, 0.22),
                rgba(255, 255, 255, 0.1)
            );
            color: white;
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
            transition: 0.2s ease;
        }

        .register-link:hover {
            background: rgba(255, 255, 255, 0.25);
        }

        .alert-error {
            background: #e53935;
            color: white;
            padding: 13px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        @media (max-width: 480px) {
            .title {
                font-size: 28px;
            }

            .login-wrapper {
                max-width: 100%;
            }
        }
    </style>
</head>
<body>

    <div class="login-wrapper">

        <div class="logo-box">
            <span class="material-symbols-rounded">sign_language</span>
        </div>

        <h1 class="title">Selamat Datang</h1>

        <div class="subtitle">
            SIBI Recognition
        </div>

        {{-- Nanti ini bisa dipakai kalau sudah ada validasi backend --}}
        @if ($errors->any())
            <div class="alert-error">
                <span class="material-symbols-rounded">error</span>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <div class="input-box">
                    <div class="input-icon">
                        <span class="material-symbols-rounded">person</span>
                    </div>
                    <input type="text" name="username" placeholder="Username atau Email" value="{{ old('username') }}" required>
                </div>
            </div>

            <div class="form-group">
                <div class="input-box">
                    <div class="input-icon">
                        <span class="material-symbols-rounded">lock</span>
                    </div>
                    <input 
                        type="password" 
                        name="password" 
                        id="password"
                        placeholder="Password"
                        required
                    >
                    <button type="button" class="toggle-password" onclick="togglePassword()">
                        <span class="material-symbols-rounded" id="passwordIcon">visibility</span>
                    </button>
                </div>
            </div>

            <button type="submit" class="login-button">
                <span class="material-symbols-rounded">login</span>
                <span>MASUK</span>
            </button>

            <div class="register-row">
                <span>Belum punya akun?</span>
                <a href="{{ route('register') }}" class="register-link">Daftar</a>
            </div>
        </form>

    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const icon = document.getElementById('passwordIcon');

            if (password.type === 'password') {
                password.type = 'text';
                icon.textContent = 'visibility_off';
            } else {
                password.type = 'password';
                icon.textContent = 'visibility';
            }
        }
    </script>

</body>
</html>