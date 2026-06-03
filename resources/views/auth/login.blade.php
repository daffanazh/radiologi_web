<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contrast Check</title>
    <meta name="description" content="Warm minimalism login form with organic curves and gentle press feedback.">
    <meta name="author" content="Aigars Silkalns / Colorlib">
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><circle cx='50' cy='50' r='48' fill='%23a855f7'/><text x='50' y='68' font-size='60' text-anchor='middle' fill='white' font-family='system-ui,sans-serif'>L</text></svg>">
    <link rel="stylesheet" href="style.css">
</head>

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

    .blob-3 {
        width: 180px;
        height: 160px;
        top: 20%;
        right: 20%;
        animation-delay: -8s;
        background: linear-gradient(45deg, rgba(192, 132, 252, 0.2), rgba(168, 85, 247, 0.15));
    }

    .blob-4 {
        width: 120px;
        height: 100px;
        bottom: 10%;
        left: 15%;
        animation-delay: -6s;
        background: linear-gradient(45deg, rgba(147, 51, 234, 0.2), rgba(126, 34, 206, 0.15));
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
        padding: 48px 40px;
        box-shadow:
            0 20px 40px rgba(109, 40, 217, 0.02),
            0 8px 24px rgba(109, 40, 217, 0.02),
            inset 0 1px 0 rgba(255, 255, 255, 0.8);
        border: 1px solid rgba(255, 255, 255, 0.4);
        position: relative;
        overflow: hidden;
    }

    .soft-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(168, 85, 247, 0.3), transparent);
    }

    .comfort-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .gentle-logo {
        position: relative;
        width: 80px;
        height: 80px;
        margin: 0 auto 24px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .logo-circle {
        position: relative;
        width: 64px;
        height: 64px;
        background: linear-gradient(135deg, #e9d5ff, #c084fc);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow:
            0 8px 16px rgba(168, 85, 247, 0.25),
            inset 0 1px 0 rgba(255, 255, 255, 0.4);
        animation: gentleBreathe 4s ease-in-out infinite;
    }

    @keyframes gentleBreathe {

        0%,
        100% {
            transform: scale(1);
            box-shadow: 0 8px 16px rgba(168, 85, 247, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.4);
        }

        50% {
            transform: scale(1.05);
            box-shadow: 0 12px 20px rgba(168, 85, 247, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.6);
        }
    }

    .comfort-icon {
        color: #581c87;
        position: relative;
        z-index: 2;
    }

    .gentle-glow {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle, rgba(168, 85, 247, 0.2) 0%, transparent 70%);
        border-radius: 50%;
        animation: glowPulse 3s ease-in-out infinite;
    }

    @keyframes glowPulse {

        0%,
        100% {
            opacity: 0.6;
            transform: scale(1);
        }

        50% {
            opacity: 0.8;
            transform: scale(1.1);
        }
    }

    .comfort-title {
        color: #581c87;
        font-size: 2rem;
        font-weight: 600;
        margin-bottom: 8px;
        letter-spacing: -0.02em;
    }

    .gentle-subtitle {
        color: rgba(88, 28, 135, 0.65);
        font-size: 15px;
        font-weight: 400;
    }

    .soft-field {
        position: relative;
        margin-bottom: 24px;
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

    .soft-field input {
        width: 100%;
        background: transparent;
        border: none;
        padding: 24px 16px 10px 16px;
        color: #581c87;
        font-size: 15px;
        font-weight: 400;
        outline: none;
        position: relative;
        z-index: 2;
        font-family: inherit;
    }

    .soft-field input::placeholder {
        color: transparent;
    }

    .soft-field label {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: rgba(88, 28, 135, 0.5);
        font-size: 15px;
        font-weight: 400;
        pointer-events: none;
        transition: all 0.3s ease;
        z-index: 3;
    }

    .soft-field input:focus+label,
    .soft-field input:not(:placeholder-shown)+label {
        top: 8px;
        font-size: 11px;
        color: #7e22ce;
        transform: translateY(0);
        font-weight: 500;
    }

    .field-accent {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0;
        height: 2px;
        background: linear-gradient(90deg, #c084fc, #a855f7);
        transition: width 0.3s ease;
        border-radius: 2px;
    }

    .field-container:focus-within .field-accent {
        width: 100%;
    }

    .soft-field:has(.gentle-toggle) input {
        padding-right: 56px;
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
        border-radius: 12px;
        transition: all 0.2s ease;
    }

    .toggle-icon {
        width: 20px;
        height: 20px;
        color: rgba(88, 28, 135, 0.5);
        transition: color 0.2s ease;
    }

    .gentle-toggle:hover {
        background: rgba(168, 85, 247, 0.1);
    }

    .gentle-toggle:hover .toggle-icon {
        color: #581c87;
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

    .comfort-options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 32px;
        flex-wrap: wrap;
        gap: 16px;
    }

    .gentle-checkbox {
        display: flex;
        align-items: center;
        cursor: pointer;
        font-size: 14px;
        color: #581c87;
        font-weight: 400;
    }

    .gentle-checkbox input[type="checkbox"] {
        display: none;
    }

    .checkbox-soft {
        width: 20px;
        height: 20px;
        margin-right: 12px;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .check-circle {
        width: 100%;
        height: 100%;
        border: 1.5px solid rgba(168, 85, 247, 0.3);
        border-radius: 6px;
        background: rgba(255, 255, 255, 0.8);
        transition: all 0.3s ease;
        position: absolute;
    }

    .check-mark {
        color: transparent;
        transition: color 0.3s ease;
        position: relative;
        z-index: 1;
    }

    .gentle-checkbox input[type="checkbox"]:checked+.checkbox-soft .check-circle {
        background: linear-gradient(135deg, #c084fc, #a855f7);
        border-color: #a855f7;
        box-shadow: 0 2px 4px rgba(168, 85, 247, 0.2);
    }

    .gentle-checkbox input[type="checkbox"]:checked+.checkbox-soft .check-mark {
        color: #ffffff;
    }

    .comfort-link {
        color: #9333ea;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.2s ease;
        position: relative;
    }

    .comfort-link::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 0;
        height: 1px;
        background: #9333ea;
        transition: width 0.3s ease;
    }

    .comfort-link:hover::after {
        width: 100%;
    }

    .comfort-link:hover {
        color: #581c87;
    }

    .comfort-button {
        width: 100%;
        background: transparent;
        color: #ffffff;
        border: none;
        border-radius: 16px;
        padding: 0;
        cursor: pointer;
        font-family: inherit;
        font-size: 15px;
        font-weight: 500;
        position: relative;
        margin-bottom: 32px;
        overflow: hidden;
        min-height: 54px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .button-background {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, #c084fc 0%, #a855f7 100%);
        transition: all 0.3s ease;
        border-radius: 16px;
    }

    .comfort-button:hover {
        transform: translateY(-1px);
    }

    .comfort-button:hover .button-background {
        background: linear-gradient(135deg, #b55fe6 0%, #9333ea 100%);
        box-shadow: 0 8px 16px rgba(168, 85, 247, 0.35);
    }

    .comfort-button:active {
        transform: translateY(0);
    }

    .button-text {
        position: relative;
        z-index: 2;
        transition: opacity 0.3s ease;
    }

    .button-loader {
        position: absolute;
        z-index: 2;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .gentle-spinner {
        width: 20px;
        height: 20px;
        position: relative;
    }

    .spinner-circle {
        width: 100%;
        height: 100%;
        border: 2px solid rgba(255, 255, 255, 0.2);
        border-top: 2px solid #ffffff;
        border-radius: 50%;
        animation: gentleSpin 1s linear infinite;
    }

    @keyframes gentleSpin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    .comfort-button.loading .button-text {
        opacity: 0;
    }

    .comfort-button.loading .button-loader {
        opacity: 1;
    }

    .button-glow {
        position: absolute;
        top: -2px;
        left: -2px;
        right: -2px;
        bottom: -2px;
        background: linear-gradient(135deg, #c084fc, #a855f7);
        border-radius: 18px;
        opacity: 0;
        filter: blur(8px);
        transition: opacity 0.3s ease;
        z-index: -1;
    }

    .comfort-button:hover .button-glow {
        opacity: 0.4;
    }

    .gentle-divider {
        display: flex;
        align-items: center;
        margin: 32px 0;
        gap: 16px;
    }

    .divider-line {
        flex: 1;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(168, 85, 247, 0.25), transparent);
    }

    .divider-text {
        color: rgba(88, 28, 135, 0.5);
        font-size: 13px;
        font-weight: 400;
    }

    .comfort-social {
        display: flex;
        gap: 12px;
        margin-bottom: 32px;
    }

    .social-soft {
        flex: 1;
        background: transparent;
        color: #581c87;
        border: 1.5px solid rgba(168, 85, 247, 0.2);
        border-radius: 12px;
        padding: 0;
        cursor: pointer;
        font-family: inherit;
        font-size: 14px;
        font-weight: 400;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.3s ease;
        min-height: 48px;
        position: relative;
        overflow: hidden;
    }

    .social-background {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.7);
        transition: all 0.3s ease;
    }

    .social-soft:hover {
        border-color: #c084fc;
        transform: translateY(-1px);
    }

    .social-soft:hover .social-background {
        background: rgba(168, 85, 247, 0.08);
    }

    .social-soft span,
    .social-soft svg {
        position: relative;
        z-index: 2;
    }

    .social-glow {
        position: absolute;
        top: -1px;
        left: -1px;
        right: -1px;
        bottom: -1px;
        background: rgba(168, 85, 247, 0.2);
        border-radius: 13px;
        opacity: 0;
        filter: blur(6px);
        transition: opacity 0.3s ease;
        z-index: 0;
    }

    .social-soft:hover .social-glow {
        opacity: 1;
    }

    /* Signup link */
    .comfort-signup {
        text-align: center;
        font-size: 14px;
        color: rgba(88, 28, 135, 0.65);
    }

    .signup-text {
        margin-right: 6px;
    }

    .signup-link {
        font-weight: 500;
    }

    .gentle-error {
        color: #d97757;
        font-size: 13px;
        font-weight: 400;
        margin-top: 6px;
        opacity: 0;
        transform: translateY(-4px);
        transition: all 0.3s ease;
        position: relative;
        z-index: 5;
    }

    .gentle-error.show {
        opacity: 1;
        transform: translateY(0);
    }

    .soft-field.error .field-container {
        border-color: #d97757;
        background: rgba(217, 119, 87, 0.05);
    }

    .soft-field.error label {
        color: #d97757;
    }

    .gentle-success {
        display: none;
        text-align: center;
        padding: 40px 20px;
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.4s ease;
    }

    .gentle-success.show {
        display: block;
        opacity: 1;
        transform: translateY(0);
    }

    .success-bloom {
        position: relative;
        width: 100px;
        height: 100px;
        margin: 0 auto 24px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .bloom-rings {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    .bloom-ring {
        position: absolute;
        border: 2px solid #c084fc;
        border-radius: 50%;
        animation: bloomExpand 1.2s ease-out forwards;
        opacity: 0;
    }

    .ring-1 {
        width: 60px;
        height: 60px;
        top: 20px;
        left: 20px;
        animation-delay: 0s;
    }

    .ring-2 {
        width: 80px;
        height: 80px;
        top: 10px;
        left: 10px;
        animation-delay: 0.2s;
    }

    .ring-3 {
        width: 100px;
        height: 100px;
        top: 0;
        left: 0;
        animation-delay: 0.4s;
    }

    @keyframes bloomExpand {
        0% {
            opacity: 0;
            transform: scale(0);
        }

        50% {
            opacity: 1;
            transform: scale(1.1);
        }

        100% {
            opacity: 0.6;
            transform: scale(1);
        }
    }

    .success-icon {
        position: relative;
        z-index: 2;
        color: #581c87;
        animation: iconBloom 0.6s ease-out 0.6s forwards;
        opacity: 0;
    }

    @keyframes iconBloom {
        0% {
            opacity: 0;
            transform: scale(0);
        }

        100% {
            opacity: 1;
            transform: scale(1);
        }
    }

    .success-title {
        color: #581c87;
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 8px;
        letter-spacing: -0.01em;
    }

    .success-desc {
        color: rgba(88, 28, 135, 0.65);
        font-size: 14px;
        font-weight: 400;
    }

    @media (max-width: 480px) {
        body {
            padding: 16px;
        }

        .soft-card {
            padding: 36px 28px;
            border-radius: 24px;
        }

        .comfort-title {
            font-size: 1.75rem;
        }

        .gentle-logo {
            width: 64px;
            height: 64px;
        }

        .logo-circle {
            width: 52px;
            height: 52px;
        }

        .comfort-options {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }

        .comfort-social {
            flex-direction: column;
        }

        .floating-shapes {
            opacity: 0.5;
        }

        .soft-blob {
            filter: blur(60px);
        }
    }

    :focus-visible {
        outline: 2px solid currentColor;
        outline-offset: 2px;
        border-radius: 4px;
    }

    @media (prefers-reduced-motion: reduce) {

        *,
        *::before,
        *::after {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
            scroll-behavior: auto !important;
        }
    }
</style>

<body>

    <div class="soft-background">
        <div class="floating-shapes">
            <div class="soft-blob blob-1"></div>
            <div class="soft-blob blob-2"></div>
            <div class="soft-blob blob-3"></div>
            <div class="soft-blob blob-4"></div>
        </div>
    </div>

    <div class="login-container">
        <div class="soft-card">
            <div class="comfort-header">
                <div class="gentle-logo">
                    <div class="logo-circle">
                        <div class="comfort-icon">
                            <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                                <path d="M16 2C8.3 2 2 8.3 2 16s6.3 14 14 14 14-6.3 14-14S23.7 2 16 2z" fill="none"
                                    stroke="currentColor" stroke-width="1.5" />
                                <path d="M12 16a4 4 0 108 0" stroke="currentColor" stroke-width="1.5"
                                    stroke-linecap="round" />
                                <circle cx="12" cy="12" r="1.5" fill="currentColor" />
                                <circle cx="20" cy="12" r="1.5" fill="currentColor" />
                            </svg>
                        </div>
                        <div class="gentle-glow"></div>
                    </div>
                </div>
                <h1 class="comfort-title">Contrast Check</h1>
                <p class="gentle-subtitle">Akses Panel Radiologi Profesional</p>
            </div>

            @if (session('status'))
                <div style="color: #581c87; font-size: 14px; text-align: center; margin-bottom: 16px;">
                    {{ session('status') }}
                </div>
            @endif

            <form class="comfort-form" id="loginForm" method="POST" action="{{ route('login') }}" novalidate>
                @csrf

                <div class="soft-field {{ $errors->has('email') ? 'error' : '' }}">
                    <div class="field-container">
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                            autocomplete="email" autofocus>
                        <label for="email">Email address</label>
                        <div class="field-accent"></div>
                    </div>
                    <span class="gentle-error {{ $errors->has('email') ? 'show' : '' }}" id="emailError">
                        {{ $errors->first('email') }}
                    </span>
                </div>

                <div class="soft-field {{ $errors->has('password') ? 'error' : '' }}">
                    <div class="field-container">
                        <input type="password" id="password" name="password" required autocomplete="current-password">
                        <label for="password">Password</label>
                        <button type="button" class="gentle-toggle" id="passwordToggle"
                            aria-label="Toggle password visibility">
                            <div class="toggle-icon">
                                <svg class="eye-open" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M10 3c-4.5 0-8.3 3.8-9 7 .7 3.2 4.5 7 9 7s8.3-3.8 9-7c-.7-3.2-4.5-7-9-7z"
                                        stroke="currentColor" stroke-width="1.5" fill="none" />
                                    <circle cx="10" cy="10" r="3" stroke="currentColor" stroke-width="1.5"
                                        fill="none" />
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
                    <span class="gentle-error {{ $errors->has('password') ? 'show' : '' }}" id="passwordError">
                        {{ $errors->first('password') }}
                    </span>
                </div>

                <button type="submit" class="comfort-button">
                    <div class="button-background"></div>
                    <span class="button-text">Masuk ke Sistem ></span>
                    <div class="button-loader">
                        <div class="gentle-spinner">
                            <div class="spinner-circle"></div>
                        </div>
                    </div>
                    <div class="button-glow"></div>
                </button>
            </form>

            <div class="comfort-signup">
                <span class="signup-text">Belum punya akun?</span>
                <a href="{{ route('register') }}" class="comfort-link signup-link">Daftar Sekarang</a>
            </div>

            <div class="gentle-success" id="successMessage">
                <div class="success-bloom">
                    <div class="bloom-rings">
                        <div class="bloom-ring ring-1"></div>
                        <div class="bloom-ring ring-2"></div>
                        <div class="bloom-ring ring-3"></div>
                    </div>
                    <div class="success-icon">
                        <svg width="28" height="28" viewBox="0 0 28 28" fill="none">
                            <path d="M8 14l5 5 11-11" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </div>
                </div>
                <h3 class="success-title">Welcome!</h3>
                <p class="success-desc">Taking you to your dashboard...</p>
            </div>
        </div>
    </div>

    @include('sweetalert::alert')
</body>

</html>

<script>
    class SoftMinimalismLoginForm {
        constructor() {
            this.form = document.getElementById('loginForm');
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
            [this.form.querySelector('#email'), this.form.querySelector('#password')].forEach(input => {
                if (!input) return;
                input.setAttribute('placeholder', ' ');
                input.addEventListener('focus', () => {
                    const c = input.closest('.field-container');
                    if (c) c.style.transform = 'translateY(-1px)';
                });
                input.addEventListener('blur', () => {
                    const c = input.closest('.field-container');
                    if (c) c.style.transform = 'translateY(0)';
                });
            });

            document.querySelectorAll('.comfort-button, .social-soft, .gentle-checkbox').forEach(el => {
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

    document.addEventListener('DOMContentLoaded', () => new SoftMinimalismLoginForm());
</script>
