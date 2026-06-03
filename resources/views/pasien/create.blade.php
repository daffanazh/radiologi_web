@extends('template.back')

@section('konten')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap');

        /* =========================================================
                STYLE MOBILE - TETAP SESUAI KODE SEBELUMNYA
            ========================================================= */
        .create-wrapper {
            padding: 20px;
            padding-bottom: 100px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 30px;
            color: #6d28d9;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            margin-bottom: 20px;
        }

        .back-btn:hover {
            color: #6d28d9;
            text-decoration: none;
        }

        .form-card {
            background: #ffffff;
            border-radius: 24px;
            padding: 24px;
            margin-bottom: 20px;
            border: 2px dashed #a855f7;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        }

        .form-section-title {
            font-size: 16px;
            font-weight: 800;
            color: #1e1b4b;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-group label {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 6px;
        }

        .form-control {
            border-radius: 12px !important;
            border: 1px solid #e2e8f0;
            padding: 12px 16px;
            background: #f8fafc;
        }

        .submit-btn {
            width: 100%;
            background: #6d28d9;
            color: #ffffff;
            padding: 16px;
            border-radius: 16px;
            font-weight: 700;
            border: none;
            margin-top: 10px;
            font-size: 16px;
        }

        .submit-btn:hover {
            background: #5b21b6;
            color: #ffffff;
        }

        .gender-radio-group {
            display: flex;
            gap: 10px;
        }

        .gender-radio-btn {
            flex: 1;
            background: #ffffff !important;
            color: #c084fc !important;
            border: 2px solid #c084fc !important;
            border-radius: 14px;
            padding: 12px 10px;
            font-size: 13px;
            font-weight: 800;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .gender-radio-btn i {
            color: #6d28d9 !important;
            font-size: 15px;
        }

        .gender-radio-group input[type="radio"]:checked+.gender-radio-btn {
            background: #6d28d9 !important;
            color: #ffffff !important;
            border-color: #6d28d9 !important;
            box-shadow: 0 8px 18px rgba(109, 40, 217, 0.25);
        }

        .gender-radio-group input[type="radio"]:checked+.gender-radio-btn i {
            color: #ffffff !important;
        }

        .exam-select-wrap {
            position: relative;
        }

        .exam-select-wrap::after {
            content: "\f078";
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 11px;
            pointer-events: none;
        }

        .exam-select {
            appearance: none;
            -webkit-appearance: none;
            width: 100%;
            border-radius: 12px !important;
            border: 1px solid #e2e8f0;
            padding: 12px 38px 12px 16px;
            background: #f8fafc;
            font-size: 13px;
            color: #475569;
            outline: none;
        }

        .exam-info-box {
            margin-top: 12px;
            background: #f3effa;
            color: #6d28d9;
            border-radius: 12px;
            padding: 12px 14px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.5;
        }

        .exam-info-box i {
            margin-top: 2px;
            font-size: 12px;
        }

        .desktop-only-create {
            display: none;
        }

        /* =========================================================
                STYLE DESKTOP / WEBSITE
                Tidak mengganggu tampilan mobile
            ========================================================= */
        @media (min-width: 768px) {
            body {
                background: #f4f6fc !important;
            }

            .mobile-layout-wrapper.create-wrapper {
                display: none !important;
            }

            .desktop-only-create {
                display: block;
            }

            .desktop-create-wrapper {
                font-family: 'Nunito', -apple-system, BlinkMacSystemFont, sans-serif;
                min-height: 100vh;
                padding: 32px;
                background:
                    radial-gradient(circle at top left, rgba(124, 58, 237, 0.16), transparent 32%),
                    radial-gradient(circle at bottom right, rgba(192, 132, 252, 0.14), transparent 34%),
                    #f4f6fc;
            }

            .desktop-create-container {
                max-width: 1180px;
                margin: 0 auto;
            }

            .desktop-topbar {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 24px;
            }

            .desktop-back-btn {
                display: inline-flex;
                align-items: center;
                gap: 9px;
                color: #6d28d9;
                font-size: 13px;
                font-weight: 900;
                text-decoration: none;
                background: #ffffff;
                border: 1px solid #ede9fe;
                padding: 12px 16px;
                border-radius: 16px;
                box-shadow: 0 10px 24px rgba(15, 23, 42, 0.05);
            }

            .desktop-back-btn:hover {
                color: #5b21b6;
                text-decoration: none;
                transform: translateY(-1px);
            }

            .desktop-breadcrumb {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                font-size: 12px;
                font-weight: 800;
                color: #94a3b8;
            }

            .desktop-breadcrumb span:last-child {
                color: #6d28d9;
            }

            .desktop-hero-create {
                position: relative;
                overflow: hidden;
                border-radius: 34px;
                padding: 34px;
                margin-bottom: 26px;
                background: linear-gradient(135deg, #4c1d95 0%, #6d28d9 48%, #a855f7 100%);
                box-shadow: 0 24px 55px rgba(109, 40, 217, 0.25);
                color: #ffffff;
            }

            .desktop-hero-create::before {
                content: "";
                position: absolute;
                width: 260px;
                height: 260px;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.11);
                right: -70px;
                top: -90px;
            }

            .desktop-hero-create::after {
                content: "\f0f0";
                font-family: "Font Awesome 5 Free";
                font-weight: 900;
                position: absolute;
                right: 42px;
                bottom: -32px;
                font-size: 155px;
                color: rgba(255, 255, 255, 0.11);
                transform: rotate(-8deg);
            }

            .desktop-hero-content {
                position: relative;
                z-index: 2;
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 26px;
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

            .desktop-hero-create h2 {
                font-size: 34px;
                line-height: 1.12;
                font-weight: 900;
                margin: 0 0 10px 0;
                letter-spacing: -0.8px;
            }

            .desktop-hero-create p {
                margin: 0;
                max-width: 650px;
                font-size: 15px;
                color: rgba(255, 255, 255, 0.82);
                font-weight: 600;
                line-height: 1.6;
            }

            .desktop-hero-icon {
                width: 86px;
                height: 86px;
                border-radius: 28px;
                background: rgba(255, 255, 255, 0.16);
                border: 1px solid rgba(255, 255, 255, 0.20);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 34px;
                flex-shrink: 0;
                backdrop-filter: blur(10px);
            }

            .desktop-form-grid {
                display: grid;
                grid-template-columns: 1.1fr 0.9fr;
                gap: 24px;
                align-items: start;
            }

            .desktop-form-card {
                background: rgba(255, 255, 255, 0.92);
                border-radius: 30px;
                padding: 26px;
                border: 1px solid rgba(226, 232, 240, 0.90);
                box-shadow: 0 18px 45px rgba(15, 23, 42, 0.06);
                backdrop-filter: blur(12px);
                margin-bottom: 22px;
            }

            .desktop-card-header {
                display: flex;
                align-items: center;
                gap: 14px;
                margin-bottom: 24px;
            }

            .desktop-card-icon {
                width: 48px;
                height: 48px;
                border-radius: 17px;
                background: #f3effa;
                color: #6d28d9;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 19px;
                flex-shrink: 0;
            }

            .desktop-card-header h4 {
                margin: 0;
                font-size: 17px;
                font-weight: 900;
                color: #1e1b4b;
            }

            .desktop-card-header p {
                margin: 3px 0 0 0;
                font-size: 12px;
                color: #64748b;
                font-weight: 700;
            }

            .desktop-form-row {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 16px;
            }

            .desktop-form-group {
                margin-bottom: 18px;
            }

            .desktop-form-group label {
                display: block;
                font-size: 12px;
                font-weight: 900;
                color: #475569;
                margin-bottom: 8px;
            }

            .desktop-input-wrap,
            .desktop-select-wrap {
                position: relative;
            }

            .desktop-input-wrap i,
            .desktop-select-wrap .left-icon {
                position: absolute;
                left: 16px;
                top: 50%;
                transform: translateY(-50%);
                color: #94a3b8;
                font-size: 14px;
                z-index: 2;
            }

            .desktop-select-wrap::after {
                content: "\f078";
                font-family: "Font Awesome 5 Free";
                font-weight: 900;
                position: absolute;
                right: 16px;
                top: 50%;
                transform: translateY(-50%);
                color: #94a3b8;
                font-size: 11px;
                pointer-events: none;
            }

            .desktop-form-control,
            .desktop-exam-select {
                width: 100%;
                border: 1.5px solid #e2e8f0;
                background: #f8fafc;
                border-radius: 16px;
                padding: 15px 16px 15px 44px;
                font-size: 14px;
                font-weight: 800;
                color: #1e1b4b;
                outline: none;
                transition: 0.2s ease;
            }

            .desktop-exam-select {
                appearance: none;
                -webkit-appearance: none;
                padding-right: 44px;
            }

            .desktop-form-control:focus,
            .desktop-exam-select:focus {
                border-color: #6d28d9;
                background: #ffffff;
                box-shadow: 0 0 0 4px rgba(109, 40, 217, 0.08);
            }

            .desktop-gender-group {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 14px;
            }

            .desktop-gender-option input {
                display: none;
            }

            .desktop-gender-option label {
                width: 100%;
                border-radius: 16px;
                border: 1.5px solid #e2e8f0;
                background: #f8fafc;
                padding: 15px 16px;
                font-size: 14px;
                font-weight: 900;
                color: #64748b;
                text-align: center;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 9px;
                transition: 0.2s ease;
            }

            .desktop-gender-option label i {
                color: #6d28d9;
            }

            .desktop-gender-option input:checked+label {
                background: #6d28d9;
                color: #ffffff !important;
                border-color: #6d28d9;
                box-shadow: 0 10px 22px rgba(109, 40, 217, 0.22);
            }

            .desktop-gender-option input:checked+label i {
                color: #ffffff !important;
            }

            .desktop-exam-note {
                margin-top: 12px;
                background: #f3effa;
                color: #6d28d9;
                border-radius: 14px;
                padding: 13px 15px;
                display: flex;
                align-items: flex-start;
                gap: 10px;
                font-size: 12px;
                font-weight: 700;
                line-height: 1.5;
            }

            .desktop-exam-note i {
                margin-top: 2px;
            }

            .desktop-submit-btn {
                width: 100%;
                background: #6d28d9;
                color: #ffffff;
                border: none;
                padding: 17px;
                border-radius: 18px;
                font-size: 14px;
                font-weight: 900;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
                box-shadow: 0 14px 28px rgba(109, 40, 217, 0.24);
                cursor: pointer;
                transition: 0.2s ease;
                margin-top: 4px;
            }

            .desktop-submit-btn:hover {
                background: #5b21b6;
                color: #ffffff;
                transform: translateY(-1px);
            }

            .desktop-side-card {
                background: rgba(255, 255, 255, 0.92);
                border-radius: 30px;
                padding: 24px;
                border: 1px solid rgba(226, 232, 240, 0.90);
                box-shadow: 0 18px 45px rgba(15, 23, 42, 0.06);
                backdrop-filter: blur(12px);
                margin-bottom: 22px;
            }

            .desktop-info-card {
                background: linear-gradient(135deg, #1e1b4b, #4c1d95);
                color: #ffffff;
                border-radius: 26px;
                padding: 24px;
                margin-bottom: 22px;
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
                font-weight: 900;
                font-size: 18px;
            }

            .desktop-info-card p {
                position: relative;
                z-index: 2;
                margin: 0;
                color: rgba(255, 255, 255, 0.82);
                font-size: 13px;
                line-height: 1.6;
                font-weight: 600;
            }

            .desktop-step-list {
                display: grid;
                gap: 13px;
            }

            .desktop-step-item {
                display: flex;
                gap: 13px;
                align-items: center;
                padding: 14px;
                border-radius: 20px;
                background: #f8fafc;
                border: 1px solid #eef2ff;
            }

            .desktop-step-number {
                width: 38px;
                height: 38px;
                border-radius: 13px;
                background: #ede9fe;
                color: #6d28d9;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: 900;
                flex-shrink: 0;
            }

            .desktop-step-item h5 {
                margin: 0;
                color: #1e1b4b;
                font-size: 13px;
                font-weight: 900;
            }

            .desktop-step-item p {
                margin: 2px 0 0 0;
                color: #64748b;
                font-size: 11px;
                font-weight: 700;
                line-height: 1.5;
            }

            .desktop-error-text {
                margin-top: 7px;
                color: #dc2626;
                font-size: 12px;
                font-weight: 800;
            }
        }

        @media (min-width: 768px) and (max-width: 1050px) {
            .desktop-form-grid {
                grid-template-columns: 1fr;
            }

            .desktop-hero-content {
                align-items: flex-start;
            }
        }
    </style>

    {{-- =========================================================
        MOBILE VERSION
    ========================================================= --}}
    <div class="mobile-layout-wrapper create-wrapper">
        <a href="{{ route('pasien.index') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar
        </a>

        <form action="{{ route('pasien.store') }}" method="POST">
            @csrf

            <div class="form-card">
                <h4 class="form-section-title">
                    <i class="fas fa-user-plus"></i> Identitas Pasien
                </h4>

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" placeholder="Masukkan nama pasien"
                        value="{{ old('nama_lengkap') }}" required>

                    @error('nama_lengkap')
                        <small class="text-danger font-weight-bold">{{ $message }}</small>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-6 form-group">
                        <label>Nomor RM</label>
                        <input type="text" name="nomor_rm" class="form-control" placeholder="Masukkan nomor RM"
                            value="{{ old('nomor_rm') }}" required>

                        @error('nomor_rm')
                            <small class="text-danger font-weight-bold">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-6 form-group">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir') }}"
                            required>

                        @error('tanggal_lahir')
                            <small class="text-danger font-weight-bold">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label>Jenis Kelamin</label>

                    <div class="gender-radio-group">
                        <input type="radio" name="jenis_kelamin" value="Laki-laki" id="lk" class="d-none"
                            {{ old('jenis_kelamin', 'Laki-laki') == 'Laki-laki' ? 'checked' : '' }}>
                        <label for="lk" class="gender-radio-btn">
                            <i class="fas fa-mars"></i>
                            Laki-laki
                        </label>

                        <input type="radio" name="jenis_kelamin" value="Perempuan" id="pr" class="d-none"
                            {{ old('jenis_kelamin') == 'Perempuan' ? 'checked' : '' }}>
                        <label for="pr" class="gender-radio-btn">
                            <i class="fas fa-venus"></i>
                            Perempuan
                        </label>
                    </div>

                    @error('jenis_kelamin')
                        <small class="text-danger font-weight-bold">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="form-card">
                <h4 class="form-section-title">
                    <i class="fas fa-weight"></i> Data Antropometri
                </h4>

                <div class="row">
                    <div class="col-6 form-group">
                        <label>Berat Badan (kg)</label>
                        <input type="number" name="berat_badan" class="form-control" placeholder="00 kg"
                            value="{{ old('berat_badan') }}" required>

                        @error('berat_badan')
                            <small class="text-danger font-weight-bold">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-6 form-group">
                        <label>Tinggi Badan (cm)</label>
                        <input type="number" name="tinggi_badan" class="form-control" placeholder="000 cm"
                            value="{{ old('tinggi_badan') }}" required>

                        @error('tinggi_badan')
                            <small class="text-danger font-weight-bold">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-card">
                <h4 class="form-section-title">
                    <i class="fas fa-briefcase-medical"></i> Jenis Pemeriksaan
                </h4>

                <div class="form-group">
                    <label>Pilih Jenis CT Scan</label>
                    <div class="exam-select-wrap">
                        <select name="ct_scan" class="exam-select">
                            <option value="">Tidak memilih CT Scan</option>
                            <option value="Brain" {{ old('ct_scan') == 'Brain' ? 'selected' : '' }}>Brain</option>
                            <option value="Thorax" {{ old('ct_scan') == 'Thorax' ? 'selected' : '' }}>Thorax</option>
                            <option value="Abdomen" {{ old('ct_scan') == 'Abdomen' ? 'selected' : '' }}>Abdomen</option>
                            <option value="Cervical" {{ old('ct_scan') == 'Cervical' ? 'selected' : '' }}>Cervical</option>
                            <option value="Lumbosacral" {{ old('ct_scan') == 'Lumbosacral' ? 'selected' : '' }}>Lumbosacral
                            </option>
                            <option value="Cardiac" {{ old('ct_scan') == 'Cardiac' ? 'selected' : '' }}>Cardiac</option>
                        </select>
                    </div>
                    @error('ct_scan')
                        <small class="text-danger font-weight-bold">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Pilih Jenis MRI</label>
                    <div class="exam-select-wrap">
                        <select name="mri" class="exam-select">
                            <option value="">Tidak memilih MRI</option>
                            <option value="Brain" {{ old('mri') == 'Brain' ? 'selected' : '' }}>Brain</option>
                            <option value="Abdomen" {{ old('mri') == 'Abdomen' ? 'selected' : '' }}>Abdomen</option>
                            <option value="Sinus" {{ old('mri') == 'Sinus' ? 'selected' : '' }}>Sinus</option>
                            <option value="Thoracolumbal" {{ old('mri') == 'Thoracolumbal' ? 'selected' : '' }}>
                                Thoracolumbal</option>
                            <option value="Cervical" {{ old('mri') == 'Cervical' ? 'selected' : '' }}>Cervical</option>
                            <option value="Breast" {{ old('mri') == 'Breast' ? 'selected' : '' }}>Breast</option>
                            <option value="Cardiac" {{ old('mri') == 'Cardiac' ? 'selected' : '' }}>Cardiac</option>
                        </select>
                    </div>
                    @error('mri')
                        <small class="text-danger font-weight-bold">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Pilih Jenis Radiologi Konvensional</label>
                    <div class="exam-select-wrap">
                        <select name="radiologi_konvensional" class="exam-select">
                            <option value="">Tidak memilih Radiologi Konvensional</option>
                            <option value="BNO IVP" {{ old('radiologi_konvensional') == 'BNO IVP' ? 'selected' : '' }}>BNO
                                IVP</option>
                            <option value="Fluoroskopi"
                                {{ old('radiologi_konvensional') == 'Fluoroskopi' ? 'selected' : '' }}>Fluoroskopi</option>
                        </select>
                    </div>
                    @error('radiologi_konvensional')
                        <small class="text-danger font-weight-bold">{{ $message }}</small>
                    @enderror
                </div>

                @error('jenis_pemeriksaan')
                    <small class="text-danger font-weight-bold">{{ $message }}</small>
                @enderror

                <div class="exam-info-box">
                    <i class="fas fa-info-circle"></i>
                    <span>
                        Pilih minimal satu jenis pemeriksaan. Jenis pemeriksaan akan digunakan sebagai acuan skrining pada
                        tahap berikutnya.
                    </span>
                </div>
            </div>

            <button type="submit" class="submit-btn">
                Daftarkan & Mulai Skrining <i class="fas fa-arrow-right ml-2"></i>
            </button>
        </form>
    </div>

    {{-- =========================================================
        DESKTOP / WEBSITE VERSION
    ========================================================= --}}
    <div class="desktop-only-create">
        <div class="desktop-create-wrapper">
            <div class="desktop-create-container">
                <div class="desktop-topbar">
                    <a href="{{ route('pasien.index') }}" class="desktop-back-btn">
                        <i class="fas fa-arrow-left"></i>
                        Kembali ke Daftar Pasien
                    </a>

                    <div class="desktop-breadcrumb">
                        <span>Dashboard</span>
                        <i class="fas fa-chevron-right" style="font-size: 10px;"></i>
                        <span>Tambah Pasien</span>
                    </div>
                </div>

                <div class="desktop-hero-create">
                    <div class="desktop-hero-content">
                        <div>
                            <div class="desktop-hero-kicker">
                                <i class="fas fa-circle" style="font-size: 8px; color: #86efac;"></i>
                                Pendaftaran Pasien Baru
                            </div>

                            <h2>Tambah Data<br>Pasien Radiologi</h2>
                            <p>
                                Masukkan identitas pasien, data antropometri, dan jenis pemeriksaan sebelum melanjutkan
                                ke proses skrining keamanan media kontras.
                            </p>
                        </div>

                        <div class="desktop-hero-icon">
                            <i class="fas fa-user-injured"></i>
                        </div>
                    </div>
                </div>

                <form action="{{ route('pasien.store') }}" method="POST">
                    @csrf

                    <div class="desktop-form-grid">
                        <div>
                            <div class="desktop-form-card">
                                <div class="desktop-card-header">
                                    <div class="desktop-card-icon">
                                        <i class="fas fa-id-card"></i>
                                    </div>
                                    <div>
                                        <h4>Identitas Pasien</h4>
                                        <p>Data utama pasien untuk registrasi pemeriksaan</p>
                                    </div>
                                </div>

                                <div class="desktop-form-group">
                                    <label for="desktop_nama_lengkap">Nama Lengkap</label>
                                    <div class="desktop-input-wrap">
                                        <i class="fas fa-user"></i>
                                        <input type="text" name="nama_lengkap" id="desktop_nama_lengkap"
                                            class="desktop-form-control" placeholder="Masukkan nama pasien"
                                            value="{{ old('nama_lengkap') }}" required>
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
                                                class="desktop-form-control" placeholder="Contoh: RM-001"
                                                value="{{ old('nomor_rm') }}" required>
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
                                                class="desktop-form-control" value="{{ old('tanggal_lahir') }}" required>
                                        </div>

                                        @error('tanggal_lahir')
                                            <div class="desktop-error-text">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="desktop-form-group">
                                    <label>Jenis Kelamin</label>

                                    <div class="desktop-gender-group">
                                        <div class="desktop-gender-option">
                                            <input type="radio" name="jenis_kelamin" value="Laki-laki" id="desktop_lk"
                                                {{ old('jenis_kelamin', 'Laki-laki') == 'Laki-laki' ? 'checked' : '' }}>
                                            <label for="desktop_lk">
                                                <i class="fas fa-mars"></i>
                                                Laki-laki
                                            </label>
                                        </div>

                                        <div class="desktop-gender-option">
                                            <input type="radio" name="jenis_kelamin" value="Perempuan" id="desktop_pr"
                                                {{ old('jenis_kelamin') == 'Perempuan' ? 'checked' : '' }}>
                                            <label for="desktop_pr">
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

                            <div class="desktop-form-card">
                                <div class="desktop-card-header">
                                    <div class="desktop-card-icon">
                                        <i class="fas fa-weight"></i>
                                    </div>
                                    <div>
                                        <h4>Data Antropometri</h4>
                                        <p>Informasi fisik pasien untuk kelengkapan data medis</p>
                                    </div>
                                </div>

                                <div class="desktop-form-row">
                                    <div class="desktop-form-group">
                                        <label for="desktop_berat_badan">Berat Badan (kg)</label>
                                        <div class="desktop-input-wrap">
                                            <i class="fas fa-weight"></i>
                                            <input type="number" name="berat_badan" id="desktop_berat_badan"
                                                class="desktop-form-control" placeholder="Contoh: 60"
                                                value="{{ old('berat_badan') }}" min="1" required>
                                        </div>

                                        @error('berat_badan')
                                            <div class="desktop-error-text">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="desktop-form-group">
                                        <label for="desktop_tinggi_badan">Tinggi Badan (cm)</label>
                                        <div class="desktop-input-wrap">
                                            <i class="fas fa-ruler-vertical"></i>
                                            <input type="number" name="tinggi_badan" id="desktop_tinggi_badan"
                                                class="desktop-form-control" placeholder="Contoh: 170"
                                                value="{{ old('tinggi_badan') }}" min="1" required>
                                        </div>

                                        @error('tinggi_badan')
                                            <div class="desktop-error-text">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="desktop-form-card">
                                <div class="desktop-card-header">
                                    <div class="desktop-card-icon">
                                        <i class="fas fa-briefcase-medical"></i>
                                    </div>
                                    <div>
                                        <h4>Jenis Pemeriksaan</h4>
                                        <p>Pilih minimal satu jenis pemeriksaan radiologi pasien</p>
                                    </div>
                                </div>

                                <div class="desktop-form-group">
                                    <label for="desktop_ct_scan">Pilih Jenis CT Scan</label>
                                    <div class="desktop-select-wrap">
                                        <i class="fas fa-notes-medical left-icon"></i>
                                        <select name="ct_scan" id="desktop_ct_scan" class="desktop-exam-select">
                                            <option value="">Tidak memilih CT Scan</option>
                                            <option value="Brain" {{ old('ct_scan') == 'Brain' ? 'selected' : '' }}>Brain
                                            </option>
                                            <option value="Thorax" {{ old('ct_scan') == 'Thorax' ? 'selected' : '' }}>
                                                Thorax</option>
                                            <option value="Abdomen" {{ old('ct_scan') == 'Abdomen' ? 'selected' : '' }}>
                                                Abdomen</option>
                                            <option value="Cervical" {{ old('ct_scan') == 'Cervical' ? 'selected' : '' }}>
                                                Cervical</option>
                                            <option value="Lumbosacral"
                                                {{ old('ct_scan') == 'Lumbosacral' ? 'selected' : '' }}>Lumbosacral
                                            </option>
                                            <option value="Cardiac" {{ old('ct_scan') == 'Cardiac' ? 'selected' : '' }}>
                                                Cardiac</option>
                                        </select>
                                    </div>
                                    @error('ct_scan')
                                        <div class="desktop-error-text">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="desktop-form-group">
                                    <label for="desktop_mri">Pilih Jenis MRI</label>
                                    <div class="desktop-select-wrap">
                                        <i class="fas fa-magnet left-icon"></i>
                                        <select name="mri" id="desktop_mri" class="desktop-exam-select">
                                            <option value="">Tidak memilih MRI</option>
                                            <option value="Brain" {{ old('mri') == 'Brain' ? 'selected' : '' }}>Brain
                                            </option>
                                            <option value="Abdomen" {{ old('mri') == 'Abdomen' ? 'selected' : '' }}>
                                                Abdomen</option>
                                            <option value="Sinus" {{ old('mri') == 'Sinus' ? 'selected' : '' }}>Sinus
                                            </option>
                                            <option value="Thoracolumbal"
                                                {{ old('mri') == 'Thoracolumbal' ? 'selected' : '' }}>Thoracolumbal
                                            </option>
                                            <option value="Cervical" {{ old('mri') == 'Cervical' ? 'selected' : '' }}>
                                                Cervical</option>
                                            <option value="Breast" {{ old('mri') == 'Breast' ? 'selected' : '' }}>Breast
                                            </option>
                                            <option value="Cardiac" {{ old('mri') == 'Cardiac' ? 'selected' : '' }}>
                                                Cardiac</option>
                                        </select>
                                    </div>
                                    @error('mri')
                                        <div class="desktop-error-text">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="desktop-form-group">
                                    <label for="desktop_radiologi_konvensional">Pilih Jenis Radiologi Konvensional</label>
                                    <div class="desktop-select-wrap">
                                        <i class="fas fa-x-ray left-icon"></i>
                                        <select name="radiologi_konvensional" id="desktop_radiologi_konvensional"
                                            class="desktop-exam-select">
                                            <option value="">Tidak memilih Radiologi Konvensional</option>
                                            <option value="BNO IVP"
                                                {{ old('radiologi_konvensional') == 'BNO IVP' ? 'selected' : '' }}>BNO IVP
                                            </option>
                                            <option value="Fluoroskopi"
                                                {{ old('radiologi_konvensional') == 'Fluoroskopi' ? 'selected' : '' }}>
                                                Fluoroskopi</option>
                                        </select>
                                    </div>
                                    @error('radiologi_konvensional')
                                        <div class="desktop-error-text">{{ $message }}</div>
                                    @enderror
                                </div>

                                @error('jenis_pemeriksaan')
                                    <div class="desktop-error-text">{{ $message }}</div>
                                @enderror

                                <div class="desktop-exam-note">
                                    <i class="fas fa-info-circle"></i>
                                    <span>
                                        Pilih minimal satu jenis pemeriksaan. Data ini akan disimpan ke kolom ct_scan, mri,
                                        atau radiologi_konvensional sesuai pilihan.
                                    </span>
                                </div>
                            </div>

                            <button type="submit" class="desktop-submit-btn">
                                Daftarkan & Mulai Skrining
                                <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>

                        <div>
                            <div class="desktop-info-card">
                                <h4>Persiapan Data Pasien</h4>
                                <p>
                                    Pastikan data pasien telah sesuai dengan identitas resmi dan rekam medis sebelum
                                    memulai proses skrining.
                                </p>
                            </div>

                            <div class="desktop-side-card">
                                <div class="desktop-card-header">
                                    <div class="desktop-card-icon">
                                        <i class="fas fa-route"></i>
                                    </div>
                                    <div>
                                        <h4>Alur Setelah Registrasi</h4>
                                        <p>Tahapan berikutnya setelah data pasien disimpan</p>
                                    </div>
                                </div>

                                <div class="desktop-step-list">
                                    <div class="desktop-step-item">
                                        <div class="desktop-step-number">1</div>
                                        <div>
                                            <h5>Skrining Awal</h5>
                                            <p>Isi riwayat alergi, asma, dan penyakit ginjal pasien.</p>
                                        </div>
                                    </div>

                                    <div class="desktop-step-item">
                                        <div class="desktop-step-number">2</div>
                                        <div>
                                            <h5>Hitung eGFR</h5>
                                            <p>Masukkan kreatinin serum untuk menilai fungsi ginjal.</p>
                                        </div>
                                    </div>

                                    <div class="desktop-step-item">
                                        <div class="desktop-step-number">3</div>
                                        <div>
                                            <h5>Hasil & Edukasi</h5>
                                            <p>Sistem menampilkan status aman atau berisiko.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="desktop-side-card">
                                <div class="desktop-card-header" style="margin-bottom: 14px;">
                                    <div class="desktop-card-icon">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                    <div>
                                        <h4>Catatan Keamanan</h4>
                                        <p>Validasi sebelum tindakan radiologi</p>
                                    </div>
                                </div>

                                <p style="font-size: 13px; color: #64748b; font-weight: 700; line-height: 1.7; margin: 0;">
                                    Data yang akurat membantu proses skrining media kontras menjadi lebih aman,
                                    terdokumentasi, dan mudah ditelusuri kembali.
                                </p>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
