<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EduLearn</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 50% 20%, #36a9e8 0%, transparent 55%),
                linear-gradient(135deg, #1685c7, #0874b5 65%, #0872ad);
        }

        /* Background lantai geometris */
        body::before {
            content: "";
            position: fixed;
            left: -15%;
            bottom: -35%;
            width: 130%;
            height: 65%;
            background:
                repeating-linear-gradient(
                    30deg,
                    transparent 0 42px,
                    rgba(255,255,255,.17) 43px 45px,
                    transparent 46px 84px
                ),
                repeating-linear-gradient(
                    150deg,
                    transparent 0 42px,
                    rgba(255,255,255,.15) 43px 45px,
                    transparent 46px 84px
                );
            transform: perspective(500px) rotateX(48deg);
            transform-origin: center top;
            pointer-events: none;
        }

        .login-wrapper {
            position: relative;
            z-index: 1;
            width: min(83vw, 900px);
            aspect-ratio: 1.78 / 1;
            display: flex;
            overflow: hidden;
            background: #fff;
            border-radius: 13px;
            box-shadow: 0 15px 40px rgba(0, 55, 100, .12);
        }

        /* Panel kiri */
        .login-visual {
            width: 46.5%;
            overflow: hidden;
            background: #91b7fa;
        }

        .login-visual img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Panel kanan */
        .login-content {
            width: 53.5%;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #fff;
            padding: 25px;
        }

        .login-form-wrapper {
            width: 80%;
            max-width: 390px;
        }

        /* Logo */
        .brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 23px;
        }

        .brand svg {
            width: 70px;
            height: 53px;
        }

        .brand-name {
            font-size: 25px;
            font-weight: 700;
            color: #111;
        }

        .brand-name span {
            color: #1767f5;
        }

        /* Heading */
        .welcome {
            text-align: center;
            margin-bottom: 25px;
        }

        .welcome h1 {
            font-size: 21px;
            font-weight: 400;
            margin-bottom: 2px;
        }

        .welcome p {
            font-size: 12px;
            color: #111;
        }

        /* Form */
        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            margin-bottom: 5px;
            color: #111;
        }

        .form-control {
            width: 100%;
            height: 43px;
            padding: 0 14px;
            border: none;
            outline: none;
            border-radius: 7px;
            background: #dce8ff;
            font-size: 12px;
            color: #222;
            transition: .2s;
        }

        .form-control:focus {
            box-shadow: 0 0 0 2px #8db5ff;
        }

        .form-control::placeholder {
            color: #77839a;
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: -2px 3px 17px;
            font-size: 9px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .remember input {
            width: 12px;
            height: 12px;
            accent-color: #1767f5;
        }

        .form-options a {
            color: #111;
            text-decoration: none;
        }

        .form-options a:hover {
            color: #1767f5;
        }

        /* Tombol login */
        .btn-login {
            display: block;
            width: 100%;
            height: 43px;
            border: none;
            border-radius: 7px;
            background: #000;
            color: #fff;
            font-size: 14px;
            cursor: pointer;
            transition: .2s;
        }

        .btn-login:hover {
            background: #1767f5;
        }

        .register-text {
            margin-top: 14px;
            text-align: center;
            font-size: 11px;
        }

        .register-text a {
            color: #1767f5;
            text-decoration: none;
            font-weight: 500;
        }

        .register-text a:hover {
            text-decoration: underline;
        }

        .error-message {
            color: #dc2626;
            font-size: 11px;
            margin-top: 5px;
        }

        .alert-error {
            padding: 10px;
            margin-bottom: 14px;
            border-radius: 6px;
            background: #fee2e2;
            color: #b91c1c;
            font-size: 12px;
        }

        /* Responsive */
        @media (max-width: 760px) {
            body {
                overflow-y: auto;
                padding: 25px 0;
            }

            .login-wrapper {
                width: min(92vw, 460px);
                aspect-ratio: auto;
                flex-direction: column;
            }

            .login-visual {
                width: 100%;
                height: 190px;
            }

            .login-content {
                width: 100%;
                padding: 30px 20px;
            }

            .login-form-wrapper {
                width: 100%;
            }

            .brand {
                margin-bottom: 18px;
            }

            .welcome {
                margin-bottom: 22px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <!-- PANEL KIRI -->
    <div class="login-visual">
        <img
            src="{{ asset('images/login-left-panel.png') }}"
            alt="Ilustrasi EduLearn"
        >
    </div>

    <!-- PANEL KANAN -->
    <div class="login-content">
        <div class="login-form-wrapper">

            <!-- LOGO -->
            <div class="brand">
                <svg viewBox="0 0 100 75" xmlns="http://www.w3.org/2000/svg">
                    <path d="M2 22 L50 4 L98 22 L50 40 Z"
                          fill="#075cff"/>
                    <path d="M20 30 V48 Q50 72 80 48 V30 L50 42 Z"
                          fill="#075cff"/>
                    <path d="M91 24 V52"
                          stroke="#075cff"
                          stroke-width="4"
                          stroke-linecap="round"/>
                    <circle cx="91" cy="56" r="4" fill="#075cff"/>
                </svg>

                <div class="brand-name">
                    Edu<span>Learn</span>
                </div>
            </div>

            <!-- HEADING -->
            <div class="welcome">
                <h1>Welcome!</h1>
                <p>Login untuk melanjutkan ke akun Anda</p>
            </div>

            @if ($errors->any())
                <div class="alert-error">
                    Email atau password tidak sesuai.
                </div>
            @endif

            <!-- FORM LOGIN -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        placeholder="Masukkan Email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                    >

                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan Password"
                        required
                        autocomplete="current-password"
                    >

                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-options">
                    <label class="remember">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                        >
                        <span>Ingat Saya</span>
                    </label>

                    <a href="{{ route('password.request') }}">
                        Lupa Password?
                    </a>
                </div>

                <button type="submit" class="btn-login">
                    Login
                </button>

                <div class="register-text">
                    Belum punya akun?
                    <a href="{{ route('register') }}">
                        Daftar sekarang
                    </a>
                </div>
            </form>

        </div>
    </div>

</div>

</body>
</html>
