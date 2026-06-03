<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Registrasi Nakes</title>
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><circle cx='50' cy='50' r='48' fill='%23a855f7'/><text x='50' y='68' font-size='60' text-anchor='middle' fill='white' font-family='system-ui,sans-serif'>L</text></svg>">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Inter', system-ui, sans-serif;
            background: linear-gradient(135deg, #fbfaff 0%, #f7f4fd 50%, #f3effa 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            line-height: 1.5;
            position: relative;
            overflow: hidden;
        }

        .soft-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        .floating-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
        }

        .soft-blob {
            position: absolute;
            border-radius: 50% 40% 60% 30%;
            background: linear-gradient(45deg, rgba(192, 132, 252, 0.25), rgba(168, 85, 247, 0.15));
            animation: softFloat 12s ease-in-out infinite;
            filter: blur(80px);
        }

        .blob-1 {
            width: 300px;
            height: 250px;
            top: -10%;
            left: -5%;
            animation-delay: 0s;
        }

        .blob-2 {
            width: 200px;
            height: 180px;
            top: 60%;
            right: -5%;
            animation-delay: -4s;
            background: linear-gradient(45deg, rgba(147, 51, 234, 0.2), rgba(126, 34, 206, 0.1));
        }

        @keyframes softFloat {

            0%,
            100% {
                transform: translate(0, 0) rotate(0deg) scale(1);
                border-radius: 50% 40% 60% 30%;
            }

            25% {
                transform: translate(30px, -20px) rotate(90deg) scale(1.1);
                border-radius: 40% 60% 30% 50%;
            }

            50% {
                transform: translate(-20px, -30px) rotate(180deg) scale(0.9);
                border-radius: 60% 30% 50% 40%;
            }

            75% {
                transform: translate(-30px, 20px) rotate(270deg) scale(1.05);
                border-radius: 30% 50% 40% 60%;
            }
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            position: relative;
            z-index: 1;
        }

        .soft-card {
            background: rgba(255, 255, 255, 0.85);
            -webkit-backdrop-filter: blur(20px);
            backdrop-filter: blur(20px);
            border-radius: 32px;
            padding: 40px 36px;
            box-shadow:
                0 20px 40px rgba(109, 40, 217, 0.02),
                0 8px 24px rgba(109, 40, 217, 0.02),
                inset 0 1px 0 rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }

        .comfort-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .comfort-title {
            color: #581c87;
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 12px;
            letter-spacing: -0.02em;
        }

        .gentle-subtitle {
            color: rgba(88, 28, 135, 0.65);
            font-size: 14.5px;
            font-weight: 400;
            line-height: 1.4;
        }

        .soft-field {
            position: relative;
            margin-bottom: 20px;
        }

        .field-container {
            position: relative;
            background: rgba(255, 255, 255, 0.7);
            border: 1.5px solid rgba(168, 85, 247, 0.2);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .field-container:focus-within {
            border-color: #c084fc;
            box-shadow: 0 0 0 3px rgba(168, 85, 247, 0.1);
            background: rgba(255, 255, 255, 0.9);
        }

        .soft-field input,
        .soft-field select {
            width: 100%;
            background: transparent;
            border: none;
            padding: 26px 16px 10px 16px;
            color: #581c87;
            font-size: 15px;
            font-weight: 400;
            outline: none;
            position: relative;
            z-index: 2;
            font-family: inherit;
        }

        .soft-field select {
            appearance: none;
            -webkit-appearance: none;
            cursor: pointer;
            padding-right: 48px;
        }

        .soft-field.select-field .field-container::after {
            content: "⌄";
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(88, 28, 135, 0.55);
            font-size: 18px;
            z-index: 3;
            pointer-events: none;
        }

        .soft-field input::placeholder {
            color: rgba(88, 28, 135, 0.35);
            transition: opacity 0.2s ease;
            opacity: 0;
        }

        .soft-field input:focus::placeholder {
            opacity: 1;
        }

        .soft-field label {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(88, 28, 135, 0.6);
            font-size: 15px;
            font-weight: 500;
            pointer-events: none;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 3;
        }

        .soft-field input:focus+label,
        .soft-field input:not(:placeholder-shown)+label,
        .soft-field select+label {
            top: 10px;
            font-size: 11.5px;
            color: #7e22ce;
            transform: translateY(0);
        }

        .field-accent {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #c084fc, #a855f7);
            transition: width 0.3s ease;
        }

        .field-container:focus-within .field-accent {
            width: 100%;
        }

        .comfort-button {
            width: 100%;
            background: transparent;
            color: #ffffff;
            border: none;
            border-radius: 16px;
            cursor: pointer;
            font-family: inherit;
            font-size: 15.5px;
            font-weight: 600;
            position: relative;
            margin-top: 12px;
            margin-bottom: 24px;
            min-height: 54px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .button-background {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, #c084fc 0%, #a855f7 100%);
            border-radius: 16px;
            z-index: 1;
        }

        .comfort-button:hover {
            transform: translateY(-1px);
        }

        .comfort-button:hover .button-background {
            background: linear-gradient(135deg, #b55fe6 0%, #9333ea 100%);
            box-shadow: 0 8px 16px rgba(168, 85, 247, 0.35);
        }

        .button-text {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .comfort-signup {
            text-align: center;
            font-size: 14.5px;
            color: rgba(88, 28, 135, 0.7);
            margin-bottom: 12px;
        }

        .signup-link {
            color: #9333ea;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .signup-link:hover {
            color: #581c87;
        }

        .kemenkes-banner {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: rgba(109, 40, 217, 0.05);
            border: 1px solid rgba(109, 40, 217, 0.08);
            border-radius: 20px;
            padding: 12px 16px;
            font-size: 12px;
            color: #581c87;
            font-weight: 500;
            margin-top: 20px;
            text-align: center;
        }

        .gentle-error {
            color: #d97757;
            font-size: 13px;
            margin-top: 5px;
            display: none;
            text-align: left;
        }

        .gentle-error.show {
            display: block;
        }

        .soft-field.error .field-container {
            border-color: #d97757;
            background: rgba(217, 119, 87, 0.03);
        }

        .soft-field.error label {
            color: #d97757;
        }

        .gentle-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            z-index: 4;
            padding: 8px;
        }

        .toggle-icon {
            width: 20px;
            height: 20px;
            color: rgba(88, 28, 135, 0.5);
        }

        .eye-closed {
            display: none;
        }

        .gentle-toggle.toggle-active .eye-open {
            display: none;
        }

        .gentle-toggle.toggle-active .eye-closed {
            display: block;
        }

        @media (max-width: 480px) {
            body {
                padding: 16px;
                overflow-y: auto;
            }

            .soft-card {
                padding: 34px 26px;
                border-radius: 28px;
            }

            .comfort-title {
                font-size: 1.9rem;
            }
        }
    </style>
</head>

<body>
    <div class="soft-background">
        <div class="floating-shapes">
            <div class="soft-blob blob-1"></div>
            <div class="soft-blob blob-2"></div>
        </div>
    </div>

    <div class="login-container">
        <div class="soft-card">

            <div class="comfort-header">
                <h1 class="comfort-title">Registrasi Nakes</h1>
                <p class="gentle-subtitle">
                    Lengkapi data diri Anda untuk mengakses sistem skrining kontras radiologi.
                </p>
            </div>

            <form id="registerForm" method="POST" action="{{ route('register') }}" novalidate>
                @csrf

                <div class="soft-field {{ $errors->has('name') ? 'error' : '' }}">
                    <div class="field-container">
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                            placeholder="Contoh: dr. Adelia Putri, Sp.Rad" required autofocus>
                        <label for="name">Nama Lengkap</label>
                        <div class="field-accent"></div>
                    </div>
                    <span class="gentle-error {{ $errors->has('name') ? 'show' : '' }}">
                        {{ $errors->first('name') }}
                    </span>
                </div>

                <div class="soft-field {{ $errors->has('nip') ? 'error' : '' }}">
                    <div class="field-container">
                        <input type="text" id="nip" name="nip" value="{{ old('nip') }}"
                            placeholder="Masukkan nomor identitas profesi" required>
                        <label for="nip">Nomor STR / NIP</label>
                        <div class="field-accent"></div>
                    </div>
                    <span class="gentle-error {{ $errors->has('nip') ? 'show' : '' }}">
                        {{ $errors->first('nip') }}
                    </span>
                </div>

                <div class="soft-field select-field {{ $errors->has('unit_kerja') ? 'error' : '' }}">
                    <div class="field-container">
                        <select id="unit_kerja" name="unit_kerja" required>
                            <option value="Unit Radiologi"
                                {{ old('unit_kerja', 'Unit Radiologi') == 'Unit Radiologi' ? 'selected' : '' }}>
                                Unit Radiologi
                            </option>
                        </select>
                        <label for="unit_kerja">Pilih Unit Kerja</label>
                        <div class="field-accent"></div>
                    </div>
                    <span class="gentle-error {{ $errors->has('unit_kerja') ? 'show' : '' }}">
                        {{ $errors->first('unit_kerja') }}
                    </span>
                </div>

                <div class="soft-field {{ $errors->has('email') ? 'error' : '' }}">
                    <div class="field-container">
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            placeholder="nama@rs-anda.com" required>
                        <label for="email">Email Institusi</label>
                        <div class="field-accent"></div>
                    </div>
                    <span class="gentle-error {{ $errors->has('email') ? 'show' : '' }}">
                        {{ $errors->first('email') }}
                    </span>
                </div>

                <div class="soft-field {{ $errors->has('password') ? 'error' : '' }}">
                    <div class="field-container">
                        <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" required>
                        <label for="password">Password</label>

                        <button type="button" class="gentle-toggle" id="passwordToggle"
                            aria-label="Toggle password visibility">
                            <div class="toggle-icon">
                                <svg class="eye-open" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <circle cx="10" cy="10" r="3" stroke="currentColor" stroke-width="1.5"
                                        fill="none" />
                                    <path d="M10 3c-4.5 0-8.3 3.8-9 7 .7 3.2 4.5 7 9 7s8.3-3.8 9-7c-.7-3.2-4.5-7-9-7z"
                                        stroke="currentColor" stroke-width="1.5" fill="none" />
                                </svg>

                                <svg class="eye-closed" width="20" height="20" viewBox="0 0 20 20"
                                    fill="none">
                                    <path
                                        d="M3 3l14 14M8.5 8.5a3 3 0 004 4m2.5-2.5C15 10 12.5 7 10 7c-.5 0-1 .1-1.5.3M10 13c-2.5 0-4.5-2-5-3 .3-.6.7-1.2 1.2-1.7"
                                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </div>
                        </button>

                        <div class="field-accent"></div>
                    </div>

                    <span class="gentle-error {{ $errors->has('password') ? 'show' : '' }}">
                        {{ $errors->first('password') }}
                    </span>
                </div>

                <button type="submit" class="comfort-button">
                    <div class="button-background"></div>
                    <span class="button-text">
                        Daftar Sekarang
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <line x1="19" y1="8" x2="19" y2="14" />
                            <line x1="22" y1="11" x2="16" y2="11" />
                        </svg>
                    </span>
                </button>
            </form>

            <div class="comfort-signup">
                <span class="signup-text">Sudah punya akun?</span>
                <a href="{{ route('login') }}" class="comfort-link signup-link">Masuk</a>
            </div>

            <div class="kemenkes-banner">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                    <path d="m9 12 2 2 4-4" />
                </svg>
                Data terenkripsi standar medis Kemenkes RI
            </div>

        </div>
    </div>

    <script>
        class SoftMinimalismRegisterForm {
            constructor() {
                this.form = document.getElementById('registerForm');

                if (this.form) {
                    this.decorate();
                    this.setupPasswordToggle();
                }
            }

            setupPasswordToggle() {
                const toggle = document.getElementById('passwordToggle');
                const passwordInput = document.getElementById('password');

                if (toggle && passwordInput) {
                    toggle.addEventListener('click', () => {
                        const isPassword = passwordInput.type === 'password';
                        passwordInput.type = isPassword ? 'text' : 'password';
                        toggle.classList.toggle('toggle-active', !isPassword);
                    });
                }
            }

            decorate() {
                ['#name', '#nip', '#unit_kerja', '#email', '#password'].forEach(selector => {
                    const input = this.form.querySelector(selector);

                    if (!input) return;

                    if (!input.hasAttribute('placeholder') && input.tagName !== 'SELECT') {
                        input.setAttribute('placeholder', ' ');
                    }

                    input.addEventListener('focus', () => {
                        const c = input.closest('.field-container');
                        if (c) c.style.transform = 'translateY(-1px)';
                    });

                    input.addEventListener('blur', () => {
                        const c = input.closest('.field-container');
                        if (c) c.style.transform = 'translateY(0)';
                    });
                });

                document.querySelectorAll('.comfort-button').forEach(el => {
                    el.addEventListener('mousedown', () => {
                        el.style.transform = 'scale(0.98)';
                    });

                    el.addEventListener('mouseup', () => {
                        el.style.transform = 'scale(1)';
                    });

                    el.addEventListener('mouseleave', () => {
                        el.style.transform = 'scale(1)';
                    });
                });
            }
        }

        document.addEventListener('DOMContentLoaded', () => new SoftMinimalismRegisterForm());
    </script>
</body>

</html>
