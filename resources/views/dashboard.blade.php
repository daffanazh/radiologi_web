@extends('template.back')
@section('konten')
    <style>
        /* Import Font Nunito */
        @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap');

        /* ==========================================================================
                               MODIFIKASI KHUSUS TAMPILAN MOBILE (HP & IPAD)
                               ========================================================================== */
        @media (max-width: 767.98px) {

            .sidebar,
            .main-header,
            .logo-header,
            .footer {
                display: none !important;
            }

            .main-panel {
                width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
                min-height: 100vh !important;
                background-color: #f4f6fc !important;
            }

            .content {
                padding: 0 !important;
                margin: 0 !important;
            }

            body {
                background-color: #f4f6fc;
            }

            .mobile-layout-wrapper {
                font-family: 'Nunito', -apple-system, sans-serif;
                margin-top: 0 !important;
                padding: 24px 20px 120px 20px !important;
                background-color: #f4f6fc;
                min-height: 100vh;
                display: block;
            }

            .mob-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 30px;
            }

            .mob-profile {
                display: flex;
                align-items: center;
                gap: 14px;
            }

            .mob-avatar {
                width: 48px;
                height: 48px;
                border-radius: 50%;
                object-fit: cover;
                border: 2px solid #ffffff;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            }

            .mob-profile-text p {
                font-size: 12px;
                color: #64748b;
                font-weight: 600;
                margin: 0 0 2px 0;
            }

            .mob-profile-text h4 {
                font-size: 16px;
                color: #1e1b4b;
                font-weight: 800;
                margin: 0;
            }

            .mob-logout-btn {
                width: 45px;
                height: 45px;
                border-radius: 50%;
                background: #ffffff;
                border: none;
                color: #ef4444;
                font-size: 16px;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
                cursor: pointer;
            }

            .mob-title {
                font-size: 30px;
                font-weight: 900;
                color: #1e1b4b;
                line-height: 1.1;
                margin-bottom: 24px;
                letter-spacing: -0.5px;
            }

            .mob-tabs-container {
                display: flex;
                gap: 12px;
                overflow-x: auto;
                padding-bottom: 10px;
                margin-bottom: 20px;
                -ms-overflow-style: none;
                scrollbar-width: none;
            }

            .mob-tabs-container::-webkit-scrollbar {
                display: none;
            }

            .mob-tab {
                white-space: nowrap;
                padding: 12px 24px;
                background: #ffffff;
                border-radius: 30px;
                font-size: 13px;
                font-weight: 800;
                color: #64748b;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.02);
            }

            .mob-tab.active {
                background: #1e1b4b;
                color: #ffffff;
                box-shadow: 0 8px 15px rgba(30, 27, 75, 0.2);
            }

            .mob-card-primary {
                background: linear-gradient(135deg, #7c3aed 0%, #c084fc 100%);
                border-radius: 36px;
                padding: 24px;
                color: #ffffff;
                margin-bottom: 20px;
                box-shadow: 0 15px 35px rgba(109, 40, 217, 0.25);
            }

            .mob-card-header {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                margin-bottom: 25px;
            }

            .icon-box-primary {
                width: 50px;
                height: 50px;
                border-radius: 18px;
                background: rgba(255, 255, 255, 0.15);
                backdrop-filter: blur(10px);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 20px;
            }

            .badge-time {
                background: rgba(255, 255, 255, 0.2);
                padding: 8px 14px;
                border-radius: 20px;
                font-size: 11px;
                font-weight: 700;
            }

            .mob-card-primary h3 {
                font-size: 22px;
                font-weight: 800;
                margin: 0 0 5px 0;
            }

            .mob-card-primary p {
                font-size: 13px;
                opacity: 0.85;
                margin: 0 0 20px 0;
                font-weight: 500;
            }

            .mob-card-footer {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .avatar-group {
                display: flex;
                align-items: center;
            }

            .avatar-group img {
                width: 32px;
                height: 32px;
                border-radius: 50%;
                border: 2px solid #5b21b6;
                margin-left: -10px;
            }

            .avatar-group img:first-child {
                margin-left: 0;
            }

            .avatar-group .more-count {
                width: 32px;
                height: 32px;
                border-radius: 50%;
                background: #ffffff;
                color: #5b21b6;
                font-size: 11px;
                font-weight: 800;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-left: -10px;
                border: 2px solid #5b21b6;
            }

            .arrow-btn-white {
                width: 40px;
                height: 40px;
                border-radius: 50%;
                background: #ffffff;
                color: #6d28d9;
                border: none;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 14px;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            }

            .mob-card-secondary {
                background: #ffffff;
                border-radius: 36px;
                padding: 24px;
                margin-bottom: 20px;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.03);
            }

            .icon-box-secondary {
                width: 50px;
                height: 50px;
                border-radius: 18px;
                background: #f3effa;
                color: #6d28d9;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 20px;
            }

            .badge-time-dark {
                background: #f1f5f9;
                color: #475569;
                padding: 8px 14px;
                border-radius: 20px;
                font-size: 11px;
                font-weight: 700;
            }

            .mob-card-secondary h3 {
                font-size: 20px;
                font-weight: 800;
                color: #1e1b4b;
                margin: 0 0 5px 0;
            }

            .mob-card-secondary p {
                font-size: 13px;
                color: #64748b;
                margin: 0 0 20px 0;
                font-weight: 600;
            }

            .arrow-btn-dark {
                width: 40px;
                height: 40px;
                border-radius: 50%;
                background: #f8f9fe;
                color: #1e1b4b;
                border: none;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 14px;
            }

            .floating-nav {
                position: fixed;
                bottom: 24px;
                left: 50%;
                transform: translateX(-50%);
                background: #1e1b4b;
                border-radius: 40px;
                display: flex;
                align-items: center;
                padding: 10px 14px;
                gap: 8px;
                box-shadow: 0 15px 30px rgba(30, 27, 75, 0.4);
                z-index: 1000;
            }

            .nav-item {
                width: 50px;
                height: 50px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #64748b;
                font-size: 20px;
                text-decoration: none;
                transition: 0.3s;
            }

            .nav-item.active {
                background: #6d28d9;
                color: #ffffff;
                box-shadow: 0 4px 12px rgba(109, 40, 217, 0.4);
            }

            .container-desktop-only {
                display: none !important;
            }

            .screening-icon-box {
                width: 58px;
                height: 58px;
                border-radius: 20px;
                background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%);
                color: #6d28d9;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 24px;
                box-shadow: 0 10px 22px rgba(109, 40, 217, 0.16);
                position: relative;
            }

            .screening-icon-box i {
                position: relative;
                z-index: 2;
            }

            .today-summary {
                margin-bottom: 22px;
            }

            .today-summary-title {
                font-size: 13px;
                font-weight: 900;
                color: #475569;
                letter-spacing: 1px;
                text-transform: uppercase;
                margin: 0 0 12px 0;
            }

            .today-summary-grid {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 14px;
            }

            .today-summary-card {
                background: #ffffff;
                border-radius: 10px;
                padding: 16px 14px;
                min-height: 86px;
                box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
            }

            .today-summary-label {
                display: flex;
                align-items: center;
                gap: 8px;
                font-size: 13px;
                font-weight: 700;
                margin-bottom: 14px;
            }

            .today-summary-label i {
                font-size: 13px;
            }

            .today-summary-value {
                font-size: 24px;
                color: #1e293b;
                line-height: 1;
                font-weight: 700;
            }

            .summary-total {
                color: #6d28d9;
            }

            .summary-done {
                color: #16a34a;
            }

            .summary-waiting {
                color: #f97316;
            }

            .summary-risk {
                color: #ef4444;
            }
        }

        @media (min-width: 768px) {
            .mobile-layout-wrapper {
                display: none !important;
            }

            .container-desktop-only {
                display: block !important;
            }

            body {
                background: #f4f6fc !important;
            }

            .desktop-dashboard {
                font-family: 'Nunito', -apple-system, BlinkMacSystemFont, sans-serif;
                padding: 28px;
                background:
                    radial-gradient(circle at top left, rgba(124, 58, 237, 0.16), transparent 34%),
                    radial-gradient(circle at bottom right, rgba(192, 132, 252, 0.16), transparent 32%),
                    #f4f6fc;
                min-height: 100vh;
            }

            .desktop-hero {
                position: relative;
                overflow: hidden;
                border-radius: 34px;
                padding: 34px;
                margin-bottom: 28px;
                background: linear-gradient(135deg, #4c1d95 0%, #6d28d9 45%, #a855f7 100%);
                box-shadow: 0 24px 55px rgba(109, 40, 217, 0.25);
                color: #ffffff;
            }

            .desktop-hero::before {
                content: "";
                position: absolute;
                width: 260px;
                height: 260px;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.11);
                right: -70px;
                top: -80px;
            }

            .desktop-hero::after {
                content: "\f7f2";
                font-family: "Font Awesome 5 Free";
                font-weight: 900;
                position: absolute;
                right: 42px;
                bottom: -28px;
                font-size: 150px;
                color: rgba(255, 255, 255, 0.11);
                transform: rotate(-8deg);
            }

            .desktop-hero-content {
                position: relative;
                z-index: 2;
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 24px;
            }

            .desktop-hero-kicker {
                display: inline-flex;
                align-items: center;
                gap: 9px;
                background: rgba(255, 255, 255, 0.14);
                border: 1px solid rgba(255, 255, 255, 0.20);
                color: #ffffff;
                padding: 9px 14px;
                border-radius: 999px;
                font-size: 12px;
                font-weight: 800;
                margin-bottom: 16px;
                backdrop-filter: blur(10px);
            }

            .desktop-hero h2 {
                font-size: 34px;
                line-height: 1.12;
                font-weight: 900;
                margin: 0 0 10px 0;
                letter-spacing: -0.8px;
            }

            .desktop-hero p {
                margin: 0;
                font-size: 15px;
                color: rgba(255, 255, 255, 0.82);
                font-weight: 600;
                max-width: 580px;
            }

            .desktop-hero-actions {
                position: relative;
                z-index: 2;
                display: flex;
                align-items: center;
                gap: 12px;
                flex-shrink: 0;
            }

            .desktop-primary-btn,
            .desktop-secondary-btn {
                display: inline-flex;
                align-items: center;
                gap: 9px;
                padding: 14px 18px;
                border-radius: 16px;
                font-size: 13px;
                font-weight: 900;
                text-decoration: none;
                transition: 0.2s ease;
            }

            .desktop-primary-btn {
                background: #ffffff;
                color: #5b21b6;
                box-shadow: 0 12px 25px rgba(30, 27, 75, 0.16);
            }

            .desktop-primary-btn:hover {
                color: #4c1d95;
                text-decoration: none;
                transform: translateY(-1px);
            }

            .desktop-secondary-btn {
                background: rgba(255, 255, 255, 0.14);
                color: #ffffff;
                border: 1px solid rgba(255, 255, 255, 0.18);
                backdrop-filter: blur(10px);
            }

            .desktop-secondary-btn:hover {
                color: #ffffff;
                text-decoration: none;
                background: rgba(255, 255, 255, 0.20);
                transform: translateY(-1px);
            }

            .desktop-summary-grid {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 18px;
                margin-bottom: 28px;
            }

            .desktop-summary-card {
                background: rgba(255, 255, 255, 0.88);
                border: 1px solid rgba(226, 232, 240, 0.86);
                border-radius: 26px;
                padding: 22px;
                box-shadow: 0 16px 40px rgba(15, 23, 42, 0.06);
                backdrop-filter: blur(12px);
                position: relative;
                overflow: hidden;
                transition: 0.2s ease;
            }

            .desktop-summary-card:hover {
                transform: translateY(-3px);
                box-shadow: 0 20px 45px rgba(15, 23, 42, 0.09);
            }

            .desktop-summary-card::after {
                content: "";
                position: absolute;
                width: 92px;
                height: 92px;
                border-radius: 50%;
                right: -32px;
                top: -32px;
                opacity: 0.14;
            }

            .desktop-summary-card.total::after {
                background: #6d28d9;
            }

            .desktop-summary-card.done::after {
                background: #16a34a;
            }

            .desktop-summary-card.waiting::after {
                background: #f97316;
            }

            .desktop-summary-card.risk::after {
                background: #ef4444;
            }

            .desktop-summary-top {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 18px;
            }

            .desktop-summary-icon {
                width: 48px;
                height: 48px;
                border-radius: 16px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 18px;
            }

            .desktop-summary-card.total .desktop-summary-icon {
                background: #f3e8ff;
                color: #6d28d9;
            }

            .desktop-summary-card.done .desktop-summary-icon {
                background: #dcfce7;
                color: #16a34a;
            }

            .desktop-summary-card.waiting .desktop-summary-icon {
                background: #ffedd5;
                color: #f97316;
            }

            .desktop-summary-card.risk .desktop-summary-icon {
                background: #fee2e2;
                color: #ef4444;
            }

            .desktop-summary-tag {
                font-size: 11px;
                font-weight: 900;
                color: #94a3b8;
                text-transform: uppercase;
                letter-spacing: 0.6px;
            }

            .desktop-summary-value {
                font-size: 34px;
                font-weight: 900;
                color: #1e1b4b;
                line-height: 1;
                margin-bottom: 8px;
            }

            .desktop-summary-label {
                font-size: 13px;
                color: #64748b;
                font-weight: 800;
            }

            .desktop-main-grid {
                display: grid;
                grid-template-columns: 1.25fr 0.75fr;
                gap: 22px;
            }

            .desktop-panel {
                background: rgba(255, 255, 255, 0.92);
                border-radius: 30px;
                padding: 24px;
                border: 1px solid rgba(226, 232, 240, 0.90);
                box-shadow: 0 18px 45px rgba(15, 23, 42, 0.06);
                backdrop-filter: blur(12px);
                min-height: 320px;
            }

            .desktop-panel-header {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                gap: 16px;
                margin-bottom: 20px;
            }

            .desktop-panel-title {
                display: flex;
                gap: 13px;
                align-items: center;
            }

            .desktop-panel-icon {
                width: 46px;
                height: 46px;
                border-radius: 16px;
                background: #f3effa;
                color: #6d28d9;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 18px;
                flex-shrink: 0;
            }

            .desktop-panel-title h4 {
                margin: 0;
                font-size: 17px;
                font-weight: 900;
                color: #1e1b4b;
            }

            .desktop-panel-title p {
                margin: 3px 0 0 0;
                font-size: 12px;
                color: #64748b;
                font-weight: 700;
            }

            .desktop-badge {
                background: #f8fafc;
                color: #64748b;
                border: 1px solid #e2e8f0;
                padding: 8px 12px;
                border-radius: 999px;
                font-size: 11px;
                font-weight: 900;
                white-space: nowrap;
            }

            .desktop-flow {
                display: grid;
                gap: 14px;
                margin-top: 10px;
            }

            .desktop-flow-item {
                display: flex;
                gap: 14px;
                align-items: center;
                background: #f8fafc;
                border: 1px solid #eef2ff;
                border-radius: 22px;
                padding: 16px;
            }

            .desktop-flow-number {
                width: 44px;
                height: 44px;
                border-radius: 15px;
                background: #6d28d9;
                color: #ffffff;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: 900;
                flex-shrink: 0;
                box-shadow: 0 10px 18px rgba(109, 40, 217, 0.18);
            }

            .desktop-flow-item:nth-child(2) .desktop-flow-number {
                background: #10b981;
            }

            .desktop-flow-item:nth-child(3) .desktop-flow-number {
                background: #f97316;
            }

            .desktop-flow-content h5 {
                margin: 0 0 4px 0;
                color: #1e1b4b;
                font-size: 14px;
                font-weight: 900;
            }

            .desktop-flow-content p {
                margin: 0;
                color: #64748b;
                font-size: 12px;
                font-weight: 700;
                line-height: 1.5;
            }

            .desktop-mini-card {
                background: linear-gradient(135deg, #1e1b4b, #4c1d95);
                color: #ffffff;
                border-radius: 26px;
                padding: 22px;
                margin-bottom: 18px;
                position: relative;
                overflow: hidden;
            }

            .desktop-mini-card::after {
                content: "\f0f1";
                font-family: "Font Awesome 5 Free";
                font-weight: 900;
                position: absolute;
                right: 16px;
                bottom: -18px;
                font-size: 86px;
                color: rgba(255, 255, 255, 0.10);
            }

            .desktop-mini-card h4 {
                position: relative;
                z-index: 2;
                margin: 0 0 8px 0;
                font-weight: 900;
                font-size: 18px;
            }

            .desktop-mini-card p {
                position: relative;
                z-index: 2;
                margin: 0;
                font-size: 13px;
                line-height: 1.6;
                color: rgba(255, 255, 255, 0.80);
                font-weight: 600;
            }

            .desktop-quick-list {
                display: grid;
                gap: 12px;
            }

            .desktop-quick-item {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 14px;
                border-radius: 20px;
                background: #f8fafc;
                border: 1px solid #eef2ff;
                text-decoration: none;
                transition: 0.2s ease;
            }

            .desktop-quick-item:hover {
                text-decoration: none;
                background: #f3effa;
                transform: translateX(4px);
            }

            .desktop-quick-icon {
                width: 38px;
                height: 38px;
                border-radius: 13px;
                background: #ede9fe;
                color: #6d28d9;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            }

            .desktop-quick-item h5 {
                margin: 0;
                font-size: 13px;
                font-weight: 900;
                color: #1e1b4b;
            }

            .desktop-quick-item p {
                margin: 2px 0 0 0;
                font-size: 11px;
                color: #64748b;
                font-weight: 700;
            }
        }

        @media (min-width: 768px) and (max-width: 1100px) {
            .desktop-summary-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .desktop-main-grid {
                grid-template-columns: 1fr;
            }

            .desktop-hero-content {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>

    {{-- =============================================== --}}
    {{-- LAYOUT KHUSUS HP (MOBILE) --}}
    {{-- =============================================== --}}
    <div class="mobile-layout-wrapper">

        <h1 class="mob-title">Dashboard<br>Radiologi</h1>

        <div class="mob-card-primary">
            <div class="mob-card-header">
                <div class="icon-box-primary"><i class="fas fa-desktop"></i></div>
                <div class="badge-time">Sistem Online</div>
            </div>
            <h3>Instalasi Radiologi</h3>
            <p>RS Sehat Sentosa &bull; Unit CT Scan</p>

            <div class="mob-card-footer">
                <div class="avatar-group">
                    <img src="https://ui-avatars.com/api/?name=A&background=fff&color=5b21b6" alt="P">
                    <img src="https://ui-avatars.com/api/?name=B&background=fff&color=5b21b6" alt="P">
                    <img src="https://ui-avatars.com/api/?name=C&background=fff&color=5b21b6" alt="P">
                    <div class="more-count">+9</div>
                </div>
            </div>
        </div>

        <div class="today-summary">
            <h5 class="today-summary-title">Ringkasan Hari Ini</h5>

            <div class="today-summary-grid">
                <div class="today-summary-card">
                    <div class="today-summary-label summary-total">
                        <i class="fas fa-user-plus"></i>
                        <span>Total Pasien</span>
                    </div>
                    <div class="today-summary-value">
                        {{ $totalPasien ?? 0 }}
                    </div>
                </div>

                <div class="today-summary-card">
                    <div class="today-summary-label summary-done">
                        <i class="fas fa-check-circle"></i>
                        <span>Selesai</span>
                    </div>
                    <div class="today-summary-value">
                        {{ $totalSelesai ?? 0 }}
                    </div>
                </div>

                <div class="today-summary-card">
                    <div class="today-summary-label summary-waiting">
                        <i class="far fa-clock"></i>
                        <span>Menunggu</span>
                    </div>
                    <div class="today-summary-value">
                        {{ $totalMenunggu ?? 0 }}
                    </div>
                </div>

                <div class="today-summary-card">
                    <div class="today-summary-label summary-risk">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span>Beresiko</span>
                    </div>
                    <div class="today-summary-value">
                        {{ $totalResiko ?? 0 }}
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- =============================================== --}}
    {{-- LAYOUT KHUSUS LAPTOP/DESKTOP (PC) --}}
    {{-- =============================================== --}}
    <div class="container-desktop-only desktop-dashboard">
        <div class="desktop-hero">
            <div class="desktop-hero-content">
                <div>
                    <div class="desktop-hero-kicker">
                        <i class="fas fa-circle" style="font-size: 8px; color: #86efac;"></i>
                        Sistem Online
                    </div>

                    <h2>Dashboard Manajemen<br>Skrining Radiologi</h2>
                    <p>
                        Pantau pasien, status skrining, dan risiko media kontras dalam satu dashboard
                    </p>
                </div>

                <div class="desktop-hero-actions">
                    <a href="{{ route('pasien.index') }}" class="desktop-primary-btn">
                        <i class="fas fa-users"></i>
                        Daftar Pasien
                    </a>
                </div>
            </div>
        </div>

        <div class="desktop-summary-grid">
            <div class="desktop-summary-card total">
                <div class="desktop-summary-top">
                    <div class="desktop-summary-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="desktop-summary-tag">Total</div>
                </div>

                <div class="desktop-summary-value">{{ $totalPasien ?? 0 }}</div>
                <div class="desktop-summary-label">Total Pasien</div>
            </div>

            <div class="desktop-summary-card done">
                <div class="desktop-summary-top">
                    <div class="desktop-summary-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="desktop-summary-tag">Selesai</div>
                </div>

                <div class="desktop-summary-value">{{ $totalSelesai ?? 0 }}</div>
                <div class="desktop-summary-label">Evaluasi Selesai</div>
            </div>

            <div class="desktop-summary-card waiting">
                <div class="desktop-summary-top">
                    <div class="desktop-summary-icon">
                        <i class="far fa-clock"></i>
                    </div>
                    <div class="desktop-summary-tag">Antrean</div>
                </div>

                <div class="desktop-summary-value">{{ $totalMenunggu ?? 0 }}</div>
                <div class="desktop-summary-label">Masih Menunggu</div>
            </div>

            <div class="desktop-summary-card risk">
                <div class="desktop-summary-top">
                    <div class="desktop-summary-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="desktop-summary-tag">Berisiko</div>
                </div>

                <div class="desktop-summary-value">{{ $totalResiko ?? 0 }}</div>
                <div class="desktop-summary-label">Pasien Berisiko</div>
            </div>
        </div>

        <div class="desktop-main-grid">
            <div class="desktop-panel">
                <div class="desktop-panel-header">
                    <div class="desktop-panel-title">
                        <div class="desktop-panel-icon">
                            <i class="fas fa-route"></i>
                        </div>
                        <div>
                            <h4>Alur Skrining Media Kontras</h4>
                            <p>Proses pemeriksaan dari identitas sampai hasil akhir</p>
                        </div>
                    </div>

                    <div class="desktop-badge">
                        3 Tahap
                    </div>
                </div>

                <div class="desktop-flow">
                    <div class="desktop-flow-item">
                        <div class="desktop-flow-number">1</div>
                        <div class="desktop-flow-content">
                            <h5>Skrining Awal</h5>
                            <p>Petugas mengisi riwayat alergi, asma, dan penyakit ginjal pasien.</p>
                        </div>
                    </div>

                    <div class="desktop-flow-item">
                        <div class="desktop-flow-number">2</div>
                        <div class="desktop-flow-content">
                            <h5>Hitung eGFR</h5>
                            <p>Sistem menghitung fungsi ginjal berdasarkan kreatinin, usia, dan jenis kelamin.</p>
                        </div>
                    </div>

                    <div class="desktop-flow-item">
                        <div class="desktop-flow-number">3</div>
                        <div class="desktop-flow-content">
                            <h5>Hasil & Edukasi</h5>
                            <p>Status aman atau berisiko ditampilkan, lalu petugas melakukan edukasi pasien.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="desktop-panel">
                <div class="desktop-mini-card">
                    <h4>Instalasi Radiologi</h4>
                    <p>
                        Sistem pemantauan pasien kontras radiologi untuk membantu proses skrining lebih cepat,
                        aman, dan terdokumentasi.
                    </p>
                </div>

                <div class="desktop-panel-header" style="margin-bottom: 14px;">
                    <div class="desktop-panel-title">
                        <div class="desktop-panel-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <div>
                            <h4>Akses Cepat</h4>
                            <p>Navigasi utama sistem</p>
                        </div>
                    </div>
                </div>

                <div class="desktop-quick-list">
                    <a href="{{ route('pasien.create') }}" class="desktop-quick-item">
                        <div class="desktop-quick-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div>
                            <h5>Tambah Pasien Baru</h5>
                            <p>Masukkan identitas pasien ke antrean</p>
                        </div>
                    </a>

                    <a href="{{ route('pasien.index') }}" class="desktop-quick-item">
                        <div class="desktop-quick-icon">
                            <i class="fas fa-list"></i>
                        </div>
                        <div>
                            <h5>Daftar Pasien</h5>
                            <p>Lihat pasien menunggu atau selesai skrining</p>
                        </div>
                    </a>

                    <a href="{{ route('profile.edit') }}" class="desktop-quick-item">
                        <div class="desktop-quick-icon">
                            <i class="fas fa-user-cog"></i>
                        </div>
                        <div>
                            <h5>Profil Petugas</h5>
                            <p>Perbarui data akun pengguna sistem</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
