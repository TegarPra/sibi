<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - {{ env('APP_NAME') }}</title>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded" rel="stylesheet">
<style>
    body {
        min-height: 100vh;
        margin: 0;
        font-family: Arial, Helvetica, sans-serif;
        background: linear-gradient(135deg, #0d47a1, #6a1b9a);
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 24px;
    }

    .register-wrapper {
        width: 100%;
        max-width: 420px;
    }

    .logo-box {
        width: 100px;
        height: 100px;
        margin: 0 auto 30px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .logo-box .material-symbols-rounded {
        color: white;
        font-size: 50px;
    }

    h1.title {
        text-align: center;
        color: white;
        font-size: 28px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .subtitle {
        text-align: center;
        color: rgba(255,255,255,0.7);
        margin-bottom: 40px;
        font-size: 16px;
    }

    .input-box {
        width: 100%;
        min-height: 55px;
        margin-bottom: 15px;
        border-radius: 15px;
        background: rgba(255,255,255,0.1);
        display: flex;
        align-items: center;
        padding: 0 12px;
    }

    .input-box input {
        flex: 1;
        border: none;
        outline: none;
        background: transparent;
        color: white;
        font-size: 15px;
        padding: 15px 0;
    }

    .input-box input::placeholder {
        color: rgba(255,255,255,0.5);
    }

    /* Icon di sebelah input */
    .input-box span.material-symbols-rounded {
        color: rgba(255,255,255,0.7);
        margin-right: 8px;
        font-size: 22px;
    }

    .input-box .toggle-password {
        background: none;
        border: none;
        color: rgba(255,255,255,0.7);
        cursor: pointer;
    }

    .btn-register {
        width: 100%;
        height: 55px;
        background: white;
        color: #0d47a1;
        font-size: 18px;
        font-weight: bold;
        border: none;
        border-radius: 15px;
        cursor: pointer;
        margin-top: 30px;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
    }

    .register-row {
        margin-top: 20px;
        display: flex;
        justify-content: center;
        align-items: center;
        color: rgba(255,255,255,0.7);
        font-size: 15px;
    }

    .register-link {
        margin-left: 5px;
        font-weight: bold;
        color: white;
        cursor: pointer;
    }

    .alert-error {
        background: #e53935;
        color: white;
        padding: 12px 15px;
        border-radius: 12px;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
    }
</style>
</head>
<body>
<div class="register-wrapper">
    <div class="logo-box">
        <span class="material-symbols-rounded">person_add</span>
    </div>

    <h1 class="title">Daftar Akun</h1>
    <div class="subtitle">Buat akun untuk memulai</div>

    <form action="{{ route('register.process') }}" method="POST">
        @csrf

        @if($errors->any())
            <div class="alert-error">
                <span class="material-symbols-rounded">error</span>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <!-- Nama Lengkap -->
        <div class="input-box">
            <span class="material-symbols-rounded">person</span>
            <input type="text" name="name" placeholder="Nama Lengkap" value="{{ old('name') }}" required>
        </div>

        <!-- Username -->
        <div class="input-box">
            <span class="material-symbols-rounded">badge</span>
            <input type="text" name="username" placeholder="Username" value="{{ old('username') }}" required>
        </div>

        <!-- Email -->
        <div class="input-box">
            <span class="material-symbols-rounded">email</span>
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
        </div>

        <!-- Password -->
        <div class="input-box">
            <span class="material-symbols-rounded">lock</span>
            <input type="password" name="password" id="password" placeholder="Password" required>
            <button type="button" class="toggle-password" onclick="togglePassword('password','passwordIcon')">
                <span class="material-symbols-rounded" id="passwordIcon">visibility</span>
            </button>
        </div>

        <!-- Konfirmasi Password -->
        <div class="input-box">
            <span class="material-symbols-rounded">lock</span>
            <input type="password" name="password_confirmation" id="confirm_password" placeholder="Konfirmasi Password" required>
            <button type="button" class="toggle-password" onclick="togglePassword('confirm_password','confirmPasswordIcon')">
                <span class="material-symbols-rounded" id="confirmPasswordIcon">visibility</span>
            </button>
        </div>

        <!-- Nomor HP -->
        <div class="input-box">
            <span class="material-symbols-rounded">phone</span>
            <input type="text" name="phone" placeholder="Nomor HP" value="{{ old('phone') }}">
        </div>

        <button type="submit" class="btn-register">
            <span class="material-symbols-rounded">person_add</span>
            DAFTAR
        </button>

        <div class="register-row">
            <span>Sudah punya akun?</span>
            <a class="register-link" href="{{ route('login') }}">Login</a>
        </div>
    </form>
</div>

<script>
function togglePassword(fieldId, iconId){
    const field = document.getElementById(fieldId);
    const icon = document.getElementById(iconId);
    if(field.type === 'password'){
        field.type = 'text';
        icon.textContent = 'visibility_off';
    }else{
        field.type = 'password';
        icon.textContent = 'visibility';
    }
}
</script>
</body>
</html>