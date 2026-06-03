<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contrast Check</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html,
        body {
            width: 100%;
            min-height: 100%;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: #f5f5fb;
            color: #271f54;
        }

        a {
            text-decoration: none;
        }

        .welcome-page {
            width: 100%;
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 18px;
            background: linear-gradient(180deg, #f8f8fc 0%, #f0f0f8 100%);
        }

        .welcome-card {
            width: 100%;
            max-width: 360px;
            text-align: center;
            margin: auto;
        }

        .brand-icon {
            width: 34px;
            height: 34px;
            margin: 0 auto 12px;
            background: linear-gradient(180deg, #8b5cf6 0%, #6d28d9 100%);
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 9px 18px rgba(109, 40, 217, 0.22);
        }

        .brand-icon i {
            color: #ffffff;
            font-size: 14px;
        }

        .welcome-title {
            font-size: 24px;
            font-weight: 900;
            color: #5f2bd8;
            line-height: 1.1;
            margin-bottom: 6px;
            letter-spacing: -0.3px;
        }

        .welcome-subtitle {
            font-size: 11px;
            color: #77768c;
            line-height: 1.45;
            max-width: 250px;
            margin: 0 auto 18px;
            font-weight: 500;
        }

        .illustration-wrapper {
            position: relative;
            width: 100%;
            height: 260px;
            background: linear-gradient(180deg, #33206f 0%, #21104c 100%);
            margin-bottom: 17px;
            overflow: hidden;
            box-shadow: 0 15px 28px rgba(30, 16, 76, 0.14);
        }

        .illustration-wrapper::before {
            content: "";
            position: absolute;
            width: 170px;
            height: 170px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(168, 85, 247, 0.28), transparent 68%);
            left: 95px;
            top: 45px;
            filter: blur(2px);
        }

        .corner-badge {
            position: absolute;
            width: 29px;
            height: 29px;
            background: #ffffff;
            color: #7c3aed;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
            box-shadow: 0 8px 16px rgba(15, 23, 42, 0.12);
            font-size: 12px;
        }

        .corner-badge.top-right {
            top: 0;
            right: 0;
            border-radius: 0 0 0 8px;
        }

        .corner-badge.bottom-left {
            bottom: 0;
            left: 0;
            border-radius: 0 8px 0 0;
        }

        .medical-scene {
            position: relative;
            width: 100%;
            height: 100%;
        }

        .floor {
            position: absolute;
            left: 38px;
            bottom: 27px;
            width: 265px;
            height: 100px;
            background: linear-gradient(145deg, #e8e9f4, #bfc5da);
            transform: skewX(-28deg) rotate(-7deg);
            box-shadow: 0 18px 28px rgba(0, 0, 0, 0.22);
        }

        .floor::before {
            content: "";
            position: absolute;
            inset: 12px 18px;
            border: 1px solid rgba(93, 62, 179, 0.22);
            border-radius: 8px;
        }

        .ct-panel-back {
            position: absolute;
            left: 48px;
            bottom: 108px;
            width: 78px;
            height: 82px;
            border-left: 2px solid rgba(196, 181, 253, 0.42);
            border-top: 2px solid rgba(196, 181, 253, 0.32);
            transform: skewY(-24deg);
            opacity: 0.55;
        }

        .ct-ring {
            position: absolute;
            left: 86px;
            bottom: 72px;
            width: 102px;
            height: 102px;
            border-radius: 27px;
            background: linear-gradient(145deg, #ffffff, #cfd4e8);
            transform: skewX(-12deg) rotate(-8deg);
            box-shadow: 0 14px 22px rgba(0, 0, 0, 0.22);
            z-index: 3;
        }

        .ct-ring::before {
            content: "";
            position: absolute;
            inset: 14px;
            border-radius: 22px;
            background: radial-gradient(circle, #ff7ae8 0%, #a855f7 33%, #ffffff 35%, #eef0fb 100%);
            box-shadow: inset 0 0 0 9px #f4f5fb;
        }

        .ct-ring::after {
            content: "";
            position: absolute;
            inset: 33px;
            border-radius: 15px;
            background: #f7f8fd;
        }

        .scan-light {
            position: absolute;
            left: 130px;
            bottom: 106px;
            width: 88px;
            height: 24px;
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.88), rgba(255, 255, 255, 0));
            transform: skewX(-25deg);
            opacity: 0.75;
            z-index: 2;
        }

        .bed {
            position: absolute;
            left: 148px;
            bottom: 83px;
            width: 128px;
            height: 27px;
            border-radius: 10px;
            background: linear-gradient(180deg, #f2f3fb, #cdd2e3);
            transform: skewX(-22deg);
            z-index: 5;
        }

        .bed::before {
            content: "";
            position: absolute;
            left: 16px;
            top: -4px;
            width: 62px;
            height: 8px;
            border-radius: 8px;
            background: #ffffff;
        }

        .bed-base {
            position: absolute;
            left: 186px;
            bottom: 61px;
            width: 95px;
            height: 29px;
            border-radius: 10px;
            background: linear-gradient(180deg, #d5d9e9, #b9bed3);
            transform: skewX(-20deg);
            z-index: 4;
        }

        .left-monitor {
            position: absolute;
            left: 43px;
            bottom: 70px;
            width: 42px;
            height: 29px;
            border-radius: 7px;
            background: #ffffff;
            transform: skewX(-12deg);
            z-index: 4;
        }

        .left-monitor::before {
            content: "";
            position: absolute;
            inset: 5px;
            border-radius: 5px;
            background: linear-gradient(180deg, #8b5cf6, #6d28d9);
        }

        .left-monitor::after {
            content: "";
            position: absolute;
            left: 18px;
            bottom: -15px;
            width: 6px;
            height: 15px;
            border-radius: 3px;
            background: #d8dbea;
        }

        .right-panel {
            position: absolute;
            right: 52px;
            bottom: 127px;
            width: 62px;
            height: 45px;
            border-radius: 8px;
            background: linear-gradient(180deg, #8b5cf6, #5b21b6);
            transform: skewX(-15deg);
            z-index: 5;
            box-shadow: 0 10px 18px rgba(0, 0, 0, 0.17);
        }

        .right-panel::before {
            content: "";
            position: absolute;
            inset: 6px;
            border-radius: 5px;
            background:
                linear-gradient(90deg, rgba(255, 255, 255, 0.23) 1px, transparent 1px),
                linear-gradient(rgba(255, 255, 255, 0.23) 1px, transparent 1px),
                linear-gradient(180deg, #c4b5fd, #7c3aed);
            background-size: 12px 12px, 12px 12px, 100% 100%;
        }

        .small-screen {
            position: absolute;
            right: 21px;
            bottom: 86px;
            width: 36px;
            height: 24px;
            border-radius: 5px;
            background: #eef0fb;
            z-index: 5;
        }

        .small-screen::before {
            content: "";
            position: absolute;
            inset: 4px;
            border-radius: 3px;
            background: linear-gradient(180deg, #8b5cf6, #6d28d9);
        }

        .small-screen::after {
            content: "";
            position: absolute;
            left: 15px;
            bottom: -16px;
            width: 5px;
            height: 16px;
            background: #d8dbea;
            border-radius: 4px;
        }

        .person {
            position: absolute;
            right: 79px;
            bottom: 77px;
            width: 22px;
            height: 62px;
            z-index: 6;
        }

        .person-head {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #f4d4c8;
            margin: 0 auto 3px;
        }

        .person-body {
            position: relative;
            width: 14px;
            height: 25px;
            border-radius: 8px 8px 4px 4px;
            background: #ffffff;
            margin: 0 auto;
        }

        .person-body::before,
        .person-body::after {
            content: "";
            position: absolute;
            width: 4px;
            height: 22px;
            border-radius: 4px;
            background: #eef0fb;
            bottom: -18px;
        }

        .person-body::before {
            left: 2px;
        }

        .person-body::after {
            right: 2px;
        }

        .person-arm-left,
        .person-arm-right {
            position: absolute;
            top: 18px;
            width: 4px;
            height: 18px;
            border-radius: 4px;
            background: #eef0fb;
        }

        .person-arm-left {
            left: 2px;
            transform: rotate(20deg);
        }

        .person-arm-right {
            right: 2px;
            transform: rotate(-22deg);
        }

        .feature-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 11px;
            margin-bottom: 16px;
        }

        .feature-item {
            background: #ffffff;
            border-radius: 5px;
            padding: 9px 5px 8px;
            box-shadow: 0 8px 18px rgba(30, 27, 75, 0.04);
            min-height: 59px;
        }

        .feature-icon {
            width: 22px;
            height: 22px;
            margin: 0 auto 5px;
            border-radius: 7px;
            background: #f1ebff;
            color: #6d28d9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
        }

        .feature-label {
            font-size: 10px;
            font-weight: 800;
            color: #33245d;
            line-height: 1.25;
        }

        .start-btn {
            width: 100%;
            height: 48px;
            border-radius: 8px;
            background: #6d28d9;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 800;
            box-shadow: 0 12px 22px rgba(109, 40, 217, 0.20);
            margin-bottom: 14px;
            transition: 0.2s ease;
        }

        .start-btn:hover {
            color: #ffffff;
            background: #5b21b6;
            transform: translateY(-1px);
        }

        .agreement {
            font-size: 9.5px;
            line-height: 1.55;
            color: #8b88a1;
            max-width: 260px;
            margin: 0 auto;
        }

        .agreement a {
            color: #5f2bd8;
            font-weight: 700;
        }

        @media (max-width: 380px) {
            .welcome-page {
                padding: 14px;
            }

            .welcome-card {
                max-width: 340px;
            }

            .illustration-wrapper {
                height: 245px;
            }

            .floor {
                left: 31px;
                width: 250px;
            }

            .ct-ring {
                left: 78px;
            }

            .bed {
                left: 138px;
            }

            .bed-base {
                left: 174px;
            }

            .right-panel {
                right: 46px;
            }

            .person {
                right: 72px;
            }
        }

        @media (min-width: 768px) {
            .welcome-page {
                align-items: center;
                justify-content: center;
                padding: 32px;
            }

            .welcome-card {
                max-width: 390px;
                padding: 0;
                background: transparent;
                border: none;
                border-radius: 0;
                box-shadow: none;
                backdrop-filter: none;
            }

            .illustration-wrapper {
                height: 275px;
            }
        }
    </style>
</head>

<body>
    <div class="welcome-page">
        <div class="welcome-card">
            <div class="brand-icon">
                <i class="fas fa-shield-alt"></i>
            </div>

            <h1 class="welcome-title">Contrast Check</h1>

            <p class="welcome-subtitle">
                Skrining Media Kontras Radiologi dan Perhitungan eGFR Pasien
            </p>

            <div class="illustration-wrapper">
                <div class="corner-badge top-right">
                    <i class="fas fa-heartbeat"></i>
                </div>

                <div class="corner-badge bottom-left">
                    <i class="fas fa-notes-medical"></i>
                </div>

                <div class="medical-scene">
                    <div class="floor"></div>
                    <div class="ct-panel-back"></div>
                    <div class="scan-light"></div>

                    <div class="ct-ring"></div>
                    <div class="bed"></div>
                    <div class="bed-base"></div>

                    <div class="left-monitor"></div>
                    <div class="right-panel"></div>
                    <div class="small-screen"></div>

                    <div class="person">
                        <div class="person-head"></div>
                        <div class="person-body"></div>
                        <div class="person-arm-left"></div>
                        <div class="person-arm-right"></div>
                    </div>
                </div>
            </div>

            <div class="feature-row">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="feature-label">Skrining Aman</div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-calculator"></i>
                    </div>
                    <div class="feature-label">Hitung eGFR</div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <div class="feature-label">Integrasi</div>
                </div>
            </div>

            <a href="{{ route('login') }}" class="start-btn">
                Mulai Sekarang
                <i class="fas fa-arrow-right"></i>
            </a>

            <p class="agreement">
                Dengan melanjutkan, Anda menyetujui
                <a href="#">Syarat &amp; Ketentuan</a>
                dan
                <a href="#">Kebijakan Privasi</a>.
            </p>
        </div>
    </div>
</body>

</html>
