@extends('template.back')

@section('konten')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap');

        /* =========================================================
               MOBILE VERSION - TETAP DIPERTAHANKAN
            ========================================================= */
        .mobile-layout-wrapper {
            min-height: 100vh;
            background: linear-gradient(180deg, #f7f9ff 0%, #eef4ff 100%);
            padding-bottom: 20px;
        }

        .patient-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 20px 14px 20px;
            margin-bottom: 6px;
        }

        .section-title-mobile {
            margin: 0;
            font-size: 18px;
            font-weight: 800;
            color: #1e293b;
            line-height: 1.3;
        }

        .section-subtitle-mobile {
            margin: 4px 0 0 0;
            font-size: 12px;
            color: #64748b;
            font-weight: 500;
        }

        .add-data-btn {
            background: #6d28d9;
            color: #fff;
            padding: 10px 16px;
            border-radius: 16px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 10px 20px rgba(109, 40, 217, 0.22);
            transition: all 0.2s ease;
        }

        .add-data-btn:hover {
            color: #fff;
            transform: translateY(-1px);
            text-decoration: none;
        }

        .patient-scroll-area {
            max-height: 74vh;
            overflow-y: auto;
            padding: 0 16px 20px 16px;
        }

        .patient-scroll-area::-webkit-scrollbar {
            width: 4px;
        }

        .patient-scroll-area::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.35);
            border-radius: 20px;
        }

        .patient-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .patient-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 24px;
            padding: 14px;
            margin-bottom: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.07);
            border: 1px solid rgba(226, 232, 240, 0.85);
            transition: all 0.2s ease;
            backdrop-filter: blur(6px);
        }

        .patient-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 35px rgba(15, 23, 42, 0.10);
        }

        .patient-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            flex: 1;
        }

        .patient-avatar {
            width: 52px;
            height: 52px;
            min-width: 52px;
            border-radius: 16px;
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
            color: #1d4ed8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: 800;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.7);
        }

        .patient-info {
            min-width: 0;
            flex: 1;
        }

        .patient-info h4 {
            margin: 0 0 4px 0;
            font-size: 15px;
            font-weight: 700;
            color: #1e293b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .patient-rm {
            margin: 0;
            font-size: 12px;
            color: #64748b;
            font-weight: 500;
        }

        .patient-meta {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 8px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .patient-meta span {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #f8fafc;
            padding: 5px 8px;
            border-radius: 10px;
        }

        .patient-right {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            justify-content: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .status-badge {
            padding: 8px 12px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            text-align: center;
            min-width: 92px;
        }

        .status-menunggu {
            background: #e0ecff;
            color: #2453d4;
        }

        .status-selesai {
            background: #dcfce7;
            color: #166534;
        }

        .status-lainnya {
            background: #f1f5f9;
            color: #475569;
        }

        .patient-arrow {
            width: 28px;
            height: 28px;
            border-radius: 10px;
            background: #f8fafc;
            color: #94a3b8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
        }

        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: #94a3b8;
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
            border: 1px solid #eef2f7;
        }

        .empty-state i {
            font-size: 34px;
            margin-bottom: 12px;
            color: #cbd5e1;
        }

        /* Default: desktop hidden, mobile visible */
        .desktop-patient-wrapper {
            display: none;
        }

        /* =========================================================
               DESKTOP / WEBSITE VERSION
               Tidak mengubah mobile
            ========================================================= */
        @media (min-width: 768px) {
            .mobile-layout-wrapper {
                display: none !important;
            }

            .desktop-patient-wrapper {
                display: block;
                font-family: 'Nunito', -apple-system, BlinkMacSystemFont, sans-serif;
                min-height: 100vh;
                padding: 28px;
                background:
                    radial-gradient(circle at top left, rgba(124, 58, 237, 0.13), transparent 30%),
                    radial-gradient(circle at bottom right, rgba(192, 132, 252, 0.12), transparent 34%),
                    #f4f6fc;
            }

            .desktop-patient-container {
                max-width: 1180px;
                margin: 0 auto;
            }

            .desktop-topbar {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 22px;
                gap: 16px;
            }

            .desktop-back-dashboard {
                display: inline-flex;
                align-items: center;
                gap: 9px;
                color: #6d28d9;
                font-size: 13px;
                font-weight: 800;
                text-decoration: none;
                background: #ffffff;
                border: 1px solid #ede9fe;
                padding: 12px 16px;
                border-radius: 16px;
                box-shadow: 0 10px 24px rgba(15, 23, 42, 0.05);
                transition: 0.2s ease;
            }

            .desktop-back-dashboard:hover {
                color: #5b21b6;
                text-decoration: none;
                transform: translateY(-1px);
            }

            .desktop-add-btn {
                display: inline-flex;
                align-items: center;
                gap: 9px;
                background: #6d28d9;
                color: #ffffff;
                border: none;
                text-decoration: none;
                padding: 12px 18px;
                border-radius: 16px;
                font-size: 13px;
                font-weight: 800;
                box-shadow: 0 12px 26px rgba(109, 40, 217, 0.22);
                transition: 0.2s ease;
            }

            .desktop-add-btn:hover {
                background: #5b21b6;
                color: #ffffff;
                text-decoration: none;
                transform: translateY(-1px);
            }

            .desktop-hero-patient {
                position: relative;
                overflow: hidden;
                border-radius: 30px;
                padding: 30px;
                margin-bottom: 22px;
                background: linear-gradient(135deg, #4c1d95 0%, #6d28d9 48%, #a855f7 100%);
                color: #ffffff;
                box-shadow: 0 22px 50px rgba(109, 40, 217, 0.22);
            }

            .desktop-hero-patient::before {
                content: "";
                position: absolute;
                width: 240px;
                height: 240px;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.10);
                right: -70px;
                top: -80px;
            }

            .desktop-hero-patient::after {
                content: "\f0c0";
                font-family: "Font Awesome 5 Free";
                font-weight: 900;
                position: absolute;
                right: 42px;
                bottom: -34px;
                font-size: 140px;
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
                border: 1px solid rgba(255, 255, 255, 0.18);
                padding: 8px 13px;
                border-radius: 999px;
                font-size: 12px;
                font-weight: 700;
                margin-bottom: 14px;
            }

            .desktop-hero-title {
                font-size: 30px;
                line-height: 1.15;
                font-weight: 800;
                margin: 0 0 8px 0;
                letter-spacing: -0.5px;
            }

            .desktop-hero-desc {
                margin: 0;
                font-size: 14px;
                color: rgba(255, 255, 255, 0.82);
                font-weight: 500;
                max-width: 610px;
                line-height: 1.6;
            }

            .desktop-hero-count {
                min-width: 140px;
                background: rgba(255, 255, 255, 0.14);
                border: 1px solid rgba(255, 255, 255, 0.18);
                border-radius: 24px;
                padding: 18px;
                text-align: center;
                backdrop-filter: blur(10px);
            }

            .desktop-hero-count .number {
                font-size: 34px;
                font-weight: 800;
                line-height: 1;
            }

            .desktop-hero-count .label {
                margin-top: 6px;
                font-size: 12px;
                font-weight: 600;
                color: rgba(255, 255, 255, 0.78);
            }

            .desktop-summary-row {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 16px;
                margin-bottom: 22px;
            }

            .desktop-summary-card {
                background: rgba(255, 255, 255, 0.9);
                border: 1px solid rgba(226, 232, 240, 0.9);
                border-radius: 24px;
                padding: 18px;
                box-shadow: 0 14px 34px rgba(15, 23, 42, 0.05);
                display: flex;
                align-items: center;
                gap: 13px;
            }

            .desktop-summary-icon {
                width: 44px;
                height: 44px;
                border-radius: 15px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 17px;
                flex-shrink: 0;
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
                background: #dbeafe;
                color: #2453d4;
            }

            .desktop-summary-card h5 {
                margin: 0;
                font-size: 20px;
                font-weight: 800;
                color: #1e1b4b;
            }

            .desktop-summary-card p {
                margin: 2px 0 0 0;
                font-size: 12px;
                font-weight: 600;
                color: #64748b;
            }

            .desktop-list-panel {
                background: rgba(255, 255, 255, 0.92);
                border: 1px solid rgba(226, 232, 240, 0.9);
                border-radius: 30px;
                padding: 24px;
                box-shadow: 0 18px 45px rgba(15, 23, 42, 0.06);
            }

            .desktop-list-header {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                gap: 16px;
                margin-bottom: 20px;
            }

            .desktop-list-title {
                display: flex;
                align-items: center;
                gap: 13px;
            }

            .desktop-list-icon {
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

            .desktop-list-title h4 {
                margin: 0;
                font-size: 17px;
                font-weight: 800;
                color: #1e1b4b;
            }

            .desktop-list-title p {
                margin: 3px 0 0 0;
                font-size: 12px;
                color: #64748b;
                font-weight: 600;
            }

            .desktop-list-badge {
                background: #f8fafc;
                color: #64748b;
                border: 1px solid #e2e8f0;
                padding: 8px 12px;
                border-radius: 999px;
                font-size: 11px;
                font-weight: 700;
                white-space: nowrap;
            }

            .desktop-table-wrap {
                overflow-x: auto;
                border-radius: 22px;
                border: 1px solid #eef2ff;
            }

            .desktop-patient-table {
                width: 100%;
                border-collapse: collapse;
                background: #ffffff;
            }

            .desktop-patient-table thead {
                background: #f8fafc;
            }

            .desktop-patient-table th {
                padding: 14px 16px;
                font-size: 11px;
                color: #64748b;
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                border-bottom: 1px solid #eef2ff;
                white-space: nowrap;
            }

            .desktop-patient-table td {
                padding: 15px 16px;
                border-bottom: 1px solid #f1f5f9;
                vertical-align: middle;
            }

            .desktop-patient-table tbody tr {
                transition: 0.2s ease;
            }

            .desktop-patient-table tbody tr:hover {
                background: #faf7ff;
            }

            .desktop-patient-name {
                display: flex;
                align-items: center;
                gap: 12px;
                min-width: 230px;
            }

            .desktop-patient-avatar {
                width: 42px;
                height: 42px;
                border-radius: 14px;
                background: linear-gradient(135deg, #ede9fe, #ddd6fe);
                color: #6d28d9;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 14px;
                font-weight: 800;
                flex-shrink: 0;
            }

            .desktop-patient-name h5 {
                margin: 0;
                font-size: 13px;
                font-weight: 800;
                color: #1e293b;
            }

            .desktop-patient-name p {
                margin: 3px 0 0 0;
                font-size: 11px;
                color: #64748b;
                font-weight: 600;
            }

            .desktop-meta-text {
                font-size: 12px;
                font-weight: 600;
                color: #475569;
                white-space: nowrap;
            }

            .desktop-meta-text i {
                color: #94a3b8;
                margin-right: 6px;
            }

            .desktop-status-pill {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 8px 11px;
                border-radius: 999px;
                font-size: 11px;
                font-weight: 800;
                text-transform: uppercase;
                white-space: nowrap;
            }

            .desktop-status-pill.status-menunggu {
                background: #e0ecff;
                color: #2453d4;
            }

            .desktop-status-pill.status-selesai {
                background: #dcfce7;
                color: #166534;
            }

            .desktop-status-pill.status-lainnya {
                background: #f1f5f9;
                color: #475569;
            }

            .desktop-action-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                padding: 9px 13px;
                border-radius: 13px;
                background: #6d28d9;
                color: #ffffff;
                text-decoration: none;
                font-size: 12px;
                font-weight: 700;
                white-space: nowrap;
                transition: 0.2s ease;
            }

            .desktop-action-btn:hover {
                background: #5b21b6;
                color: #ffffff;
                text-decoration: none;
                transform: translateY(-1px);
            }

            .desktop-empty-state {
                text-align: center;
                padding: 56px 24px;
                background: #ffffff;
                border-radius: 24px;
                color: #94a3b8;
                border: 1px solid #eef2ff;
            }

            .desktop-empty-state i {
                font-size: 42px;
                color: #cbd5e1;
                margin-bottom: 12px;
            }

            .desktop-empty-state h5 {
                margin: 0 0 5px 0;
                font-size: 15px;
                color: #475569;
                font-weight: 800;
            }

            .desktop-empty-state p {
                margin: 0;
                font-size: 13px;
                color: #94a3b8;
            }
        }

        @media (min-width: 768px) and (max-width: 1050px) {
            .desktop-summary-row {
                grid-template-columns: 1fr;
            }

            .desktop-hero-content {
                flex-direction: column;
                align-items: flex-start;
            }

            .desktop-hero-count {
                width: 100%;
                text-align: left;
            }
        }
    </style>

    {{-- =========================================================
        MOBILE VERSION - TIDAK DIUBAH
    ========================================================= --}}
    <div class="mobile-layout-wrapper">
        <div class="patient-header">
            <div>
                <h3 class="section-title-mobile">Pasien Hari Ini ({{ $totalPasien }})</h3>
                <p class="section-subtitle-mobile">Daftar pasien yang masuk hari ini</p>
            </div>

            <a href="{{ route('pasien.create') }}" class="add-data-btn">
                <i class="fas fa-plus"></i> Tambah
            </a>
        </div>

        <div class="patient-scroll-area">
            @forelse ($pasiens as $pasien)
                @php
                    $words = preg_split('/\s+/', trim($pasien->nama_lengkap));
                    $initials = strtoupper(mb_substr($words[0] ?? '', 0, 1) . mb_substr($words[1] ?? '', 0, 1)) ?: 'P';

                    $statusClass =
                        $pasien->status == 'menunggu'
                            ? 'status-menunggu'
                            : ($pasien->status == 'selesai'
                                ? 'status-selesai'
                                : 'status-lainnya');

                    $skrining = $pasien->skriningTerakhir;

                    if ($pasien->status == 'selesai' && $skrining) {
                        $targetRoute = route('skrining.hasil', $skrining->id);
                    } elseif ($pasien->status == 'menunggu' && $skrining) {
                        $targetRoute = route('skrining.hitung-egfr', $skrining->id);
                    } else {
                        $targetRoute = route('skrining.create', $pasien->id);
                    }
                @endphp

                <a href="{{ $targetRoute }}" class="patient-link">
                    <div class="patient-card">
                        <div class="patient-left">
                            <div class="patient-avatar">
                                {{ $initials }}
                            </div>

                            <div class="patient-info">
                                <h4>{{ $pasien->nama_lengkap }}</h4>
                                <p class="patient-rm">RM #{{ $pasien->nomor_rm }}</p>

                                <div class="patient-meta">
                                    <span>
                                        <i class="fas fa-user-circle"></i>
                                        {{ $pasien->jk_singkat }}, {{ $pasien->usia }}
                                    </span>
                                    <span>
                                        <i class="fas fa-clock"></i>
                                        {{ $pasien->created_at->format('H:i') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="patient-right">
                            <div class="status-badge {{ $statusClass }}">
                                {{ $pasien->status }}
                            </div>
                            <div class="patient-arrow">
                                <i class="fas fa-chevron-right"></i>
                            </div>
                        </div>
                    </div>
                </a>
            @empty
                <div class="empty-state">
                    <i class="fas fa-bed"></i>
                    <p style="margin: 0; font-weight: 600;">Tidak ada data pasien</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- =========================================================
        DESKTOP / WEBSITE VERSION
    ========================================================= --}}
    <div class="desktop-patient-wrapper">
        <div class="desktop-patient-container">
            <div class="desktop-topbar">
                <a href="{{ route('dashboard') }}" class="desktop-back-dashboard">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Dashboard
                </a>

                <a href="{{ route('pasien.create') }}" class="desktop-add-btn">
                    <i class="fas fa-plus"></i>
                    Tambah Pasien
                </a>
            </div>

            <div class="desktop-hero-patient">
                <div class="desktop-hero-content">
                    <div>
                        <div class="desktop-hero-kicker">
                            <i class="fas fa-circle" style="font-size: 8px; color: #86efac;"></i>
                            Antrean Pasien Aktif
                        </div>

                        <h2 class="desktop-hero-title">Daftar Pasien<br>Radiologi</h2>
                        <p class="desktop-hero-desc">
                            Kelola pasien yang masuk hari ini, lanjutkan proses skrining, hitung eGFR,
                            atau lihat hasil akhir skrining media kontras.
                        </p>
                    </div>

                    <div class="desktop-hero-count">
                        <div class="number">{{ $totalPasien ?? 0 }}</div>
                        <div class="label">Total Pasien</div>
                    </div>
                </div>
            </div>

            <div class="desktop-summary-row">
                <div class="desktop-summary-card total">
                    <div class="desktop-summary-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <h5>{{ $totalPasien ?? 0 }}</h5>
                        <p>Total pasien hari ini</p>
                    </div>
                </div>

                <div class="desktop-summary-card done">
                    <div class="desktop-summary-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <h5>{{ $totalSelesai ?? 0 }}</h5>
                        <p>Pasien selesai skrining</p>
                    </div>
                </div>

                <div class="desktop-summary-card waiting">
                    <div class="desktop-summary-icon">
                        <i class="far fa-clock"></i>
                    </div>
                    <div>
                        <h5>{{ $totalMenunggu ?? 0 }}</h5>
                        <p>Pasien masih menunggu</p>
                    </div>
                </div>
            </div>

            <div class="desktop-list-panel">
                <div class="desktop-list-header">
                    <div class="desktop-list-title">
                        <div class="desktop-list-icon">
                            <i class="fas fa-list-ul"></i>
                        </div>
                        <div>
                            <h4>Data Antrean Pasien</h4>
                            <p>Klik tombol lanjut untuk membuka tahap skrining pasien</p>
                        </div>
                    </div>

                    <div class="desktop-list-badge">
                        {{ $totalPasien ?? 0 }} Data
                    </div>
                </div>

                @if ($pasiens->count() > 0)
                    <div class="desktop-table-wrap">
                        <table class="desktop-patient-table">
                            <thead>
                                <tr>
                                    <th>Pasien</th>
                                    <th>Jenis Kelamin / Usia</th>
                                    <th>Waktu Masuk</th>
                                    <th>Status</th>
                                    <th style="text-align: right;">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($pasiens as $pasien)
                                    @php
                                        $words = preg_split('/\s+/', trim($pasien->nama_lengkap));
                                        $initials =
                                            strtoupper(
                                                mb_substr($words[0] ?? '', 0, 1) . mb_substr($words[1] ?? '', 0, 1),
                                            ) ?:
                                            'P';

                                        $statusClass =
                                            $pasien->status == 'menunggu'
                                                ? 'status-menunggu'
                                                : ($pasien->status == 'selesai'
                                                    ? 'status-selesai'
                                                    : 'status-lainnya');

                                        $skrining = $pasien->skriningTerakhir;

                                        if ($pasien->status == 'selesai' && $skrining) {
                                            $targetRoute = route('skrining.hasil', $skrining->id);
                                        } elseif ($pasien->status == 'menunggu' && $skrining) {
                                            $targetRoute = route('skrining.hitung-egfr', $skrining->id);
                                        } else {
                                            $targetRoute = route('skrining.create', $pasien->id);
                                        }
                                    @endphp

                                    <tr>
                                        <td>
                                            <div class="desktop-patient-name">
                                                <div class="desktop-patient-avatar">
                                                    {{ $initials }}
                                                </div>
                                                <div>
                                                    <h5>{{ $pasien->nama_lengkap }}</h5>
                                                    <p>RM #{{ $pasien->nomor_rm }}</p>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="desktop-meta-text">
                                                <i class="fas fa-user-circle"></i>
                                                {{ $pasien->jk_singkat }}, {{ $pasien->usia }}
                                            </div>
                                        </td>

                                        <td>
                                            <div class="desktop-meta-text">
                                                <i class="fas fa-clock"></i>
                                                {{ $pasien->created_at->format('H:i') }}
                                            </div>
                                        </td>

                                        <td>
                                            <span class="desktop-status-pill {{ $statusClass }}">
                                                <i class="fas fa-circle" style="font-size: 6px;"></i>
                                                {{ $pasien->status }}
                                            </span>
                                        </td>

                                        <td style="text-align: right;">
                                            <a href="{{ $targetRoute }}" class="desktop-action-btn">
                                                Lanjut
                                                <i class="fas fa-chevron-right"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="desktop-empty-state">
                        <i class="fas fa-bed"></i>
                        <h5>Tidak ada data pasien</h5>
                        <p>Belum ada pasien yang masuk ke antrean hari ini.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
