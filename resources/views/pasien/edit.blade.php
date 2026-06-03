@extends('template.back')

@section('konten')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap');

        /* =========================================================
               MOBILE VERSION - TETAP DIPERTAHANKAN
            ========================================================= */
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

            .edit-pasien-wrapper {
                display: block;
            }

            .desktop-edit-wrapper {
                display: none !important;
            }
        }

        .edit-pasien-wrapper {
            font-family: 'Nunito', -apple-system, sans-serif;
            min-height: 100vh;
            background: #f4f6fc;
            padding: 24px 20px 120px 20px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #6d28d9;
            font-weight: 800;
            font-size: 14px;
            text-decoration: none;
            margin-bottom: 20px;
        }

        .back-link:hover {
            color: #6d28d9;
            text-decoration: none;
        }

        .edit-title {
            font-size: 30px;
            font-weight: 900;
            color: #1e1b4b;
            line-height: 1.1;
            margin-bottom: 22px;
            letter-spacing: -0.5px;
        }

        .edit-hero {
            background: linear-gradient(135deg, #7c3aed 0%, #c084fc 100%);
            color: #ffffff;
            border-radius: 30px;
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: 0 15px 35px rgba(109, 40, 217, 0.25);
            position: relative;
            overflow: hidden;
        }

        .edit-hero::after {
            content: "\f0f0";
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            position: absolute;
            right: 18px;
            bottom: -22px;
            font-size: 92px;
            color: rgba(255, 255, 255, 0.13);
            transform: rotate(8deg);
        }

        .edit-avatar-box {
            width: 62px;
            height: 62px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.17);
            backdrop-filter: blur(10px);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 16px;
            position: relative;
            z-index: 2;
        }

        .edit-hero h3 {
            font-size: 21px;
            font-weight: 900;
            margin: 0 0 6px 0;
            position: relative;
            z-index: 2;
        }

        .edit-hero p {
            font-size: 13px;
            margin: 0;
            opacity: 0.9;
            font-weight: 600;
            position: relative;
            z-index: 2;
            line-height: 1.6;
        }

        .edit-card {
            background: #ffffff;
            border-radius: 26px;
            padding: 22px;
            margin-bottom: 18px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.04);
            border: 1px solid #eef2ff;
        }

        .edit-card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .edit-icon-box {
            width: 42px;
            height: 42px;
            border-radius: 15px;
            background: #f3effa;
            color: #6d28d9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
        }

        .edit-card-header h4 {
            font-size: 16px;
            font-weight: 900;
            color: #1e1b4b;
            margin: 0;
        }

        .edit-card-header p {
            font-size: 12px;
            color: #64748b;
            margin: 2px 0 0 0;
            font-weight: 600;
        }

        .form-group-edit {
            margin-bottom: 16px;
        }

        .form-group-edit label {
            display: block;
            font-size: 12px;
            font-weight: 800;
            color: #475569;
            margin-bottom: 8px;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 14px;
        }

        .input-edit {
            width: 100%;
            border: 1.5px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 15px;
            padding: 14px 15px 14px 42px;
            font-size: 14px;
            font-weight: 700;
            color: #1e1b4b;
            outline: none;
        }

        .input-edit:focus {
            border-color: #6d28d9;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(109, 40, 217, 0.08);
        }

        .gender-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .gender-option input {
            display: none;
        }

        .gender-option label {
            width: 100%;
            border-radius: 15px;
            border: 1.5px solid #e2e8f0;
            background: #f8fafc;
            padding: 14px;
            font-size: 13px;
            font-weight: 800;
            color: #64748b;
            text-align: center;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
        }

        .gender-option input:checked+label {
            background: #6d28d9;
            color: #ffffff !important;
            border-color: #6d28d9;
            box-shadow: 0 8px 18px rgba(109, 40, 217, 0.22);
        }

        .gender-option input:checked+label i {
            color: #ffffff !important;
        }

        .gender-option input:checked+label * {
            color: #ffffff !important;
        }

        .error-text {
            font-size: 12px;
            color: #dc2626;
            margin-top: 7px;
            font-weight: 700;
        }

        .btn-update {
            width: 100%;
            background: #6d28d9;
            color: #ffffff;
            border: none;
            padding: 16px;
            border-radius: 16px;
            font-size: 14px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            box-shadow: 0 10px 22px rgba(109, 40, 217, 0.23);
            cursor: pointer;
            margin-top: 4px;
        }

        .btn-update:hover {
            background: #5b21b6;
            color: #ffffff;
        }

        /* =========================================================
               DESKTOP / WEBSITE VERSION
               Tidak mengubah mobile
            ========================================================= */
        .desktop-edit-wrapper {
            display: none;
        }

        @media (min-width: 768px) {
            body {
                background: #f4f6fc !important;
            }

            .edit-pasien-wrapper {
                display: none !important;
            }

            .desktop-edit-wrapper {
                display: block;
                font-family: 'Nunito', -apple-system, BlinkMacSystemFont, sans-serif;
                min-height: 100vh;
                padding: 28px;
                background:
                    radial-gradient(circle at top left, rgba(124, 58, 237, 0.13), transparent 30%),
                    radial-gradient(circle at bottom right, rgba(192, 132, 252, 0.12), transparent 34%),
                    #f4f6fc;
            }

            .desktop-edit-container {
                max-width: 1120px;
                margin: 0 auto;
            }

            .desktop-topbar {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 22px;
                gap: 16px;
            }

            .desktop-back-dashboard,
            .desktop-back-previous {
                display: inline-flex;
                align-items: center;
                gap: 9px;
                font-size: 13px;
                font-weight: 700;
                text-decoration: none;
                border-radius: 15px;
                padding: 11px 15px;
                transition: 0.2s ease;
            }

            .desktop-back-dashboard {
                color: #6d28d9;
                background: #ffffff;
                border: 1px solid #ede9fe;
                box-shadow: 0 10px 24px rgba(15, 23, 42, 0.05);
            }

            .desktop-back-dashboard:hover {
                color: #5b21b6;
                text-decoration: none;
                transform: translateY(-1px);
            }

            .desktop-back-previous {
                color: #475569;
                background: #f8fafc;
                border: 1px solid #e2e8f0;
            }

            .desktop-back-previous:hover {
                color: #1e293b;
                text-decoration: none;
                background: #ffffff;
            }

            .desktop-hero-edit {
                position: relative;
                overflow: hidden;
                border-radius: 30px;
                padding: 30px;
                margin-bottom: 24px;
                background: linear-gradient(135deg, #4c1d95 0%, #6d28d9 48%, #a855f7 100%);
                color: #ffffff;
                box-shadow: 0 22px 50px rgba(109, 40, 217, 0.22);
            }

            .desktop-hero-edit::before {
                content: "";
                position: absolute;
                width: 240px;
                height: 240px;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.10);
                right: -70px;
                top: -80px;
            }

            .desktop-hero-edit::after {
                content: "\f0f0";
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
                max-width: 620px;
                line-height: 1.6;
            }

            .desktop-hero-mini {
                min-width: 210px;
                background: rgba(255, 255, 255, 0.14);
                border: 1px solid rgba(255, 255, 255, 0.18);
                border-radius: 24px;
                padding: 18px;
                backdrop-filter: blur(10px);
            }

            .desktop-hero-mini h5 {
                margin: 0 0 6px 0;
                font-size: 15px;
                font-weight: 800;
                color: #ffffff;
            }

            .desktop-hero-mini p {
                margin: 0;
                font-size: 12px;
                color: rgba(255, 255, 255, 0.78);
                font-weight: 500;
                line-height: 1.5;
            }

            .desktop-edit-grid {
                display: grid;
                grid-template-columns: 1.05fr 0.95fr;
                gap: 22px;
                align-items: start;
            }

            .desktop-card {
                background: rgba(255, 255, 255, 0.92);
                border: 1px solid rgba(226, 232, 240, 0.9);
                border-radius: 28px;
                padding: 24px;
                box-shadow: 0 18px 45px rgba(15, 23, 42, 0.06);
                backdrop-filter: blur(12px);
                margin-bottom: 20px;
            }

            .desktop-card-header {
                display: flex;
                align-items: center;
                gap: 13px;
                margin-bottom: 20px;
            }

            .desktop-card-icon {
                width: 44px;
                height: 44px;
                border-radius: 16px;
                background: #f3effa;
                color: #6d28d9;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 17px;
                flex-shrink: 0;
            }

            .desktop-card-header h4 {
                margin: 0;
                font-size: 16px;
                font-weight: 800;
                color: #1e1b4b;
            }

            .desktop-card-header p {
                margin: 3px 0 0 0;
                font-size: 12px;
                color: #64748b;
                font-weight: 500;
            }

            .desktop-form-row {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 15px;
            }

            .desktop-form-group {
                margin-bottom: 16px;
            }

            .desktop-form-group label {
                display: block;
                font-size: 12px;
                font-weight: 700;
                color: #475569;
                margin-bottom: 8px;
            }

            .desktop-input-wrap {
                position: relative;
            }

            .desktop-input-wrap i {
                position: absolute;
                left: 15px;
                top: 50%;
                transform: translateY(-50%);
                color: #94a3b8;
                font-size: 14px;
                z-index: 2;
            }

            .desktop-input {
                width: 100%;
                border: 1.5px solid #e2e8f0;
                background: #f8fafc;
                border-radius: 16px;
                padding: 14px 15px 14px 42px;
                font-size: 14px;
                font-weight: 600;
                color: #1e1b4b;
                outline: none;
                transition: 0.2s ease;
            }

            .desktop-input:focus {
                border-color: #6d28d9;
                background: #ffffff;
                box-shadow: 0 0 0 4px rgba(109, 40, 217, 0.08);
            }

            .desktop-gender-row {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 12px;
            }

            .desktop-gender-option input {
                display: none;
            }

            .desktop-gender-option label {
                width: 100%;
                border-radius: 16px;
                border: 1.5px solid #e2e8f0;
                background: #f8fafc;
                padding: 14px;
                font-size: 13px;
                font-weight: 700;
                color: #64748b;
                text-align: center;
                cursor: pointer;
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 8px;
                transition: 0.2s ease;
            }

            .desktop-gender-option label i {
                color: #6d28d9;
            }

            .desktop-gender-option input:checked+label {
                background: #6d28d9;
                color: #ffffff !important;
                border-color: #6d28d9;
                box-shadow: 0 10px 22px rgba(109, 40, 217, 0.20);
            }

            .desktop-gender-option input:checked+label i {
                color: #ffffff !important;
            }

            .desktop-error-text {
                font-size: 12px;
                color: #dc2626;
                margin-top: 7px;
                font-weight: 700;
            }

            .desktop-update-btn {
                width: 100%;
                background: #6d28d9;
                color: #ffffff;
                border: none;
                padding: 15px;
                border-radius: 17px;
                font-size: 14px;
                font-weight: 700;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 9px;
                box-shadow: 0 12px 26px rgba(109, 40, 217, 0.22);
                cursor: pointer;
                transition: 0.2s ease;
                margin-top: 4px;
            }

            .desktop-update-btn:hover {
                background: #5b21b6;
                color: #ffffff;
                transform: translateY(-1px);
            }

            .desktop-info-card {
                background: linear-gradient(135deg, #1e1b4b, #4c1d95);
                color: #ffffff;
                border-radius: 26px;
                padding: 22px;
                margin-bottom: 20px;
                position: relative;
                overflow: hidden;
            }

            .desktop-info-card::after {
                content: "\f481";
                font-family: "Font Awesome 5 Free";
                font-weight: 900;
                position: absolute;
                right: 18px;
                bottom: -18px;
                font-size: 86px;
                color: rgba(255, 255, 255, 0.10);
            }

            .desktop-info-card h4 {
                position: relative;
                z-index: 2;
                margin: 0 0 8px 0;
                font-size: 17px;
                font-weight: 800;
            }

            .desktop-info-card p {
                position: relative;
                z-index: 2;
                margin: 0;
                font-size: 13px;
                line-height: 1.6;
                color: rgba(255, 255, 255, 0.82);
                font-weight: 500;
            }

            .desktop-data-list {
                display: grid;
                gap: 12px;
            }

            .desktop-data-item {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 13px;
                background: #f8fafc;
                border: 1px solid #eef2ff;
                border-radius: 18px;
            }

            .desktop-data-icon {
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

            .desktop-data-item h5 {
                margin: 0;
                font-size: 12px;
                font-weight: 700;
                color: #64748b;
            }

            .desktop-data-item p {
                margin: 2px 0 0 0;
                font-size: 13px;
                font-weight: 700;
                color: #1e1b4b;
            }
        }

        @media (min-width: 768px) and (max-width: 1050px) {
            .desktop-edit-grid {
                grid-template-columns: 1fr;
            }

            .desktop-hero-content {
                flex-direction: column;
                align-items: flex-start;
            }

            .desktop-hero-mini {
                width: 100%;
            }
        }
    </style>

    {{-- =========================================================
        MOBILE VERSION - TIDAK DIUBAH
    ========================================================= --}}
    <div class="edit-pasien-wrapper">
        <a href="{{ url()->previous() }}" class="back-link">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>

        <div class="edit-card">
            <div class="edit-card-header">
                <div class="edit-icon-box">
                    <i class="fas fa-id-card"></i>
                </div>
                <div>
                    <h4>Informasi Pasien</h4>
                    <p>Perbarui data identitas dan fisik pasien</p>
                </div>
            </div>

            <form action="{{ route('pasien.update', $pasien->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group-edit">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <div class="input-wrap">
                        <i class="fas fa-user"></i>
                        <input type="text" name="nama_lengkap" id="nama_lengkap" class="input-edit"
                            value="{{ old('nama_lengkap', $pasien->nama_lengkap) }}" required>
                    </div>

                    @error('nama_lengkap')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group-edit">
                    <label for="nomor_rm">Nomor RM</label>
                    <div class="input-wrap">
                        <i class="fas fa-hashtag"></i>
                        <input type="text" name="nomor_rm" id="nomor_rm" class="input-edit"
                            value="{{ old('nomor_rm', $pasien->nomor_rm) }}" required>
                    </div>

                    @error('nomor_rm')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group-edit">
                    <label for="tanggal_lahir">Tanggal Lahir</label>
                    <div class="input-wrap">
                        <i class="fas fa-calendar-alt"></i>
                        <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="input-edit"
                            value="{{ old('tanggal_lahir', \Carbon\Carbon::parse($pasien->tanggal_lahir)->format('Y-m-d')) }}"
                            required>
                    </div>

                    @error('tanggal_lahir')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group-edit">
                    <label>Jenis Kelamin</label>

                    <div class="gender-row">
                        <div class="gender-option">
                            <input type="radio" name="jenis_kelamin" id="jk_laki" value="Laki-laki"
                                {{ old('jenis_kelamin', $pasien->jenis_kelamin) == 'Laki-laki' ? 'checked' : '' }}>
                            <label for="jk_laki">
                                <i class="fas fa-mars"></i>
                                Laki-laki
                            </label>
                        </div>

                        <div class="gender-option">
                            <input type="radio" name="jenis_kelamin" id="jk_perempuan" value="Perempuan"
                                {{ old('jenis_kelamin', $pasien->jenis_kelamin) == 'Perempuan' ? 'checked' : '' }}>
                            <label for="jk_perempuan">
                                <i class="fas fa-venus"></i>
                                Perempuan
                            </label>
                        </div>
                    </div>

                    @error('jenis_kelamin')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group-edit">
                    <label for="berat_badan">Berat Badan</label>
                    <div class="input-wrap">
                        <i class="fas fa-weight"></i>
                        <input type="number" name="berat_badan" id="berat_badan" class="input-edit"
                            value="{{ old('berat_badan', $pasien->berat_badan) }}" min="1" required>
                    </div>

                    @error('berat_badan')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group-edit">
                    <label for="tinggi_badan">Tinggi Badan</label>
                    <div class="input-wrap">
                        <i class="fas fa-ruler-vertical"></i>
                        <input type="number" name="tinggi_badan" id="tinggi_badan" class="input-edit"
                            value="{{ old('tinggi_badan', $pasien->tinggi_badan) }}" min="1" required>
                    </div>

                    @error('tinggi_badan')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn-update">
                    <i class="fas fa-save"></i>
                    Simpan Perubahan Data
                </button>
            </form>
        </div>
    </div>

    {{-- =========================================================
        DESKTOP / WEBSITE VERSION
    ========================================================= --}}
    <div class="desktop-edit-wrapper">
        <div class="desktop-edit-container">
            <div class="desktop-topbar">
                <a href="{{ route('dashboard') }}" class="desktop-back-dashboard">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Dashboard
                </a>

                <a href="{{ url()->previous() }}" class="desktop-back-previous">
                    <i class="fas fa-chevron-left"></i>
                    Kembali Sebelumnya
                </a>
            </div>

            <div class="desktop-hero-edit">
                <div class="desktop-hero-content">
                    <div>
                        <div class="desktop-hero-kicker">
                            <i class="fas fa-circle" style="font-size: 8px; color: #86efac;"></i>
                            Ubah Data Pasien
                        </div>

                        <h2 class="desktop-hero-title">Perbarui Identitas<br>Pasien Radiologi</h2>
                        <p class="desktop-hero-desc">
                            Sesuaikan data identitas dan antropometri pasien sebelum melanjutkan proses skrining media
                            kontras.
                        </p>
                    </div>

                    <div class="desktop-hero-mini">
                        <h5>{{ $pasien->nama_lengkap }}</h5>
                        <p>
                            RM #{{ $pasien->nomor_rm }}<br>
                            {{ $pasien->jenis_kelamin }} &bull; {{ $pasien->usia }}
                        </p>
                    </div>
                </div>
            </div>

            <form action="{{ route('pasien.update', $pasien->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="desktop-edit-grid">
                    <div>
                        <div class="desktop-card">
                            <div class="desktop-card-header">
                                <div class="desktop-card-icon">
                                    <i class="fas fa-id-card"></i>
                                </div>
                                <div>
                                    <h4>Informasi Pasien</h4>
                                    <p>Perbarui data identitas pasien</p>
                                </div>
                            </div>

                            <div class="desktop-form-group">
                                <label for="desktop_nama_lengkap">Nama Lengkap</label>
                                <div class="desktop-input-wrap">
                                    <i class="fas fa-user"></i>
                                    <input type="text" name="nama_lengkap" id="desktop_nama_lengkap"
                                        class="desktop-input" value="{{ old('nama_lengkap', $pasien->nama_lengkap) }}"
                                        required>
                                </div>

                                @error('nama_lengkap')
                                    <div class="desktop-error-text">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="desktop-form-row">
                                <div class="desktop-form-group">
                                    <label for="desktop_nomor_rm">Nomor RM</label>
                                    <div class="desktop-input-wrap">
                                        <i class="fas fa-hashtag"></i>
                                        <input type="text" name="nomor_rm" id="desktop_nomor_rm"
                                            class="desktop-input" value="{{ old('nomor_rm', $pasien->nomor_rm) }}"
                                            required>
                                    </div>

                                    @error('nomor_rm')
                                        <div class="desktop-error-text">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="desktop-form-group">
                                    <label for="desktop_tanggal_lahir">Tanggal Lahir</label>
                                    <div class="desktop-input-wrap">
                                        <i class="fas fa-calendar-alt"></i>
                                        <input type="date" name="tanggal_lahir" id="desktop_tanggal_lahir"
                                            class="desktop-input"
                                            value="{{ old('tanggal_lahir', \Carbon\Carbon::parse($pasien->tanggal_lahir)->format('Y-m-d')) }}"
                                            required>
                                    </div>

                                    @error('tanggal_lahir')
                                        <div class="desktop-error-text">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="desktop-form-group">
                                <label>Jenis Kelamin</label>

                                <div class="desktop-gender-row">
                                    <div class="desktop-gender-option">
                                        <input type="radio" name="jenis_kelamin" id="desktop_jk_laki"
                                            value="Laki-laki"
                                            {{ old('jenis_kelamin', $pasien->jenis_kelamin) == 'Laki-laki' ? 'checked' : '' }}>
                                        <label for="desktop_jk_laki">
                                            <i class="fas fa-mars"></i>
                                            Laki-laki
                                        </label>
                                    </div>

                                    <div class="desktop-gender-option">
                                        <input type="radio" name="jenis_kelamin" id="desktop_jk_perempuan"
                                            value="Perempuan"
                                            {{ old('jenis_kelamin', $pasien->jenis_kelamin) == 'Perempuan' ? 'checked' : '' }}>
                                        <label for="desktop_jk_perempuan">
                                            <i class="fas fa-venus"></i>
                                            Perempuan
                                        </label>
                                    </div>
                                </div>

                                @error('jenis_kelamin')
                                    <div class="desktop-error-text">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="desktop-card">
                            <div class="desktop-card-header">
                                <div class="desktop-card-icon">
                                    <i class="fas fa-weight"></i>
                                </div>
                                <div>
                                    <h4>Data Antropometri</h4>
                                    <p>Perbarui data fisik pasien</p>
                                </div>
                            </div>

                            <div class="desktop-form-row">
                                <div class="desktop-form-group">
                                    <label for="desktop_berat_badan">Berat Badan</label>
                                    <div class="desktop-input-wrap">
                                        <i class="fas fa-weight"></i>
                                        <input type="number" name="berat_badan" id="desktop_berat_badan"
                                            class="desktop-input" value="{{ old('berat_badan', $pasien->berat_badan) }}"
                                            min="1" required>
                                    </div>

                                    @error('berat_badan')
                                        <div class="desktop-error-text">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="desktop-form-group">
                                    <label for="desktop_tinggi_badan">Tinggi Badan</label>
                                    <div class="desktop-input-wrap">
                                        <i class="fas fa-ruler-vertical"></i>
                                        <input type="number" name="tinggi_badan" id="desktop_tinggi_badan"
                                            class="desktop-input"
                                            value="{{ old('tinggi_badan', $pasien->tinggi_badan) }}" min="1"
                                            required>
                                    </div>

                                    @error('tinggi_badan')
                                        <div class="desktop-error-text">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="desktop-update-btn">
                            <i class="fas fa-save"></i>
                            Simpan Perubahan Data
                        </button>
                    </div>

                    <div>
                        <div class="desktop-info-card">
                            <h4>Validasi Data Pasien</h4>
                            <p>
                                Pastikan data pasien sesuai rekam medis agar proses skrining, perhitungan eGFR,
                                dan hasil rekomendasi tetap akurat.
                            </p>
                        </div>

                        <div class="desktop-card">
                            <div class="desktop-card-header">
                                <div class="desktop-card-icon">
                                    <i class="fas fa-clipboard-list"></i>
                                </div>
                                <div>
                                    <h4>Ringkasan Saat Ini</h4>
                                    <p>Data pasien sebelum diperbarui</p>
                                </div>
                            </div>

                            <div class="desktop-data-list">
                                <div class="desktop-data-item">
                                    <div class="desktop-data-icon">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div>
                                        <h5>Nama Pasien</h5>
                                        <p>{{ $pasien->nama_lengkap }}</p>
                                    </div>
                                </div>

                                <div class="desktop-data-item">
                                    <div class="desktop-data-icon">
                                        <i class="fas fa-hashtag"></i>
                                    </div>
                                    <div>
                                        <h5>Nomor RM</h5>
                                        <p>{{ $pasien->nomor_rm }}</p>
                                    </div>
                                </div>

                                <div class="desktop-data-item">
                                    <div class="desktop-data-icon">
                                        <i class="fas fa-user-circle"></i>
                                    </div>
                                    <div>
                                        <h5>Jenis Kelamin / Usia</h5>
                                        <p>{{ $pasien->jenis_kelamin }} &bull; {{ $pasien->usia }}</p>
                                    </div>
                                </div>

                                <div class="desktop-data-item">
                                    <div class="desktop-data-icon">
                                        <i class="fas fa-ruler-combined"></i>
                                    </div>
                                    <div>
                                        <h5>Tinggi / Berat</h5>
                                        <p>{{ $pasien->tinggi_badan }} cm &bull; {{ $pasien->berat_badan }} kg</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
