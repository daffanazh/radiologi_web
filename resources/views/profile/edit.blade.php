@extends('template.back')

@section('konten')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap');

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
        }

        .profile-wrapper {
            font-family: 'Nunito', -apple-system, sans-serif;
            min-height: 100vh;
            background: #f4f6fc;
            padding: 24px 20px 120px 20px;
        }

        .profile-title {
            font-size: 30px;
            font-weight: 900;
            color: #1e1b4b;
            line-height: 1.1;
            margin-bottom: 22px;
            letter-spacing: -0.5px;
        }

        .profile-hero {
            background: linear-gradient(135deg, #7c3aed 0%, #c084fc 100%);
            color: #ffffff;
            border-radius: 30px;
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: 0 15px 35px rgba(109, 40, 217, 0.25);
            position: relative;
            overflow: hidden;
        }

        .profile-hero::after {
            content: "\f007";
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            position: absolute;
            right: 18px;
            bottom: -22px;
            font-size: 92px;
            color: rgba(255, 255, 255, 0.13);
            transform: rotate(8deg);
        }

        .profile-avatar-box {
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

        .profile-hero h3 {
            font-size: 21px;
            font-weight: 900;
            margin: 0 0 6px 0;
            position: relative;
            z-index: 2;
        }

        .profile-hero p {
            font-size: 13px;
            margin: 0;
            opacity: 0.9;
            font-weight: 600;
            position: relative;
            z-index: 2;
            line-height: 1.6;
        }

        .profile-card {
            background: #ffffff;
            border-radius: 26px;
            padding: 22px;
            margin-bottom: 18px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.04);
            border: 1px solid #eef2ff;
        }

        .profile-card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .profile-icon-box {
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

        .profile-card-header h4 {
            font-size: 16px;
            font-weight: 900;
            color: #1e1b4b;
            margin: 0;
        }

        .profile-card-header p {
            font-size: 12px;
            color: #64748b;
            margin: 2px 0 0 0;
            font-weight: 600;
        }

        .profile-form-group {
            margin-bottom: 16px;
        }

        .profile-form-group label {
            display: block;
            font-size: 12px;
            font-weight: 800;
            color: #475569;
            margin-bottom: 8px;
        }

        .profile-input-wrap {
            position: relative;
        }

        .profile-input-wrap i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 14px;
        }

        .profile-input {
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

        .profile-input-unit-kerja {
            width: 100%;
            border: 1.5px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 15px;
            padding: 14px 15px 14px 42px;
            font-size: 14px;
            font-weight: 700;
            color: #c5c5c5;
            outline: none;
        }

        .profile-input:focus {
            border-color: #6d28d9;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(109, 40, 217, 0.08);
        }

        .profile-error {
            font-size: 12px;
            color: #dc2626;
            margin-top: 7px;
            font-weight: 700;
        }

        .profile-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
            padding: 12px 14px;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .profile-btn {
            width: 100%;
            background: #6d28d9;
            color: #ffffff;
            border: none;
            padding: 16px;
            border-radius: 16px;
            font-size: 14px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            box-shadow: 0 10px 22px rgba(109, 40, 217, 0.23);
            cursor: pointer;
            margin-top: 4px;
        }

        .profile-btn:hover {
            background: #5b21b6;
            color: #ffffff;
        }

        .danger-zone {
            background: #fff7f7;
            border: 1px solid #fecaca;
        }

        .danger-zone .profile-icon-box {
            background: #fee2e2;
            color: #dc2626;
        }

        .danger-zone .profile-card-header h4 {
            color: #dc2626;
        }

        .danger-text {
            font-size: 13px;
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 16px;
            font-weight: 600;
        }

        .btn-danger-profile {
            width: 100%;
            background: #dc2626;
            color: #ffffff;
            border: none;
            padding: 16px;
            border-radius: 16px;
            font-size: 14px;
            font-weight: 900;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            cursor: pointer;
        }

        @media (min-width: 768px) {
            .profile-wrapper {
                max-width: 760px;
                margin: 0 auto;
                padding-top: 35px;
            }
        }
    </style>

    <div class="profile-wrapper">

        <div class="profile-card">
            <div class="profile-card-header">
                <div class="profile-icon-box">
                    <i class="fas fa-id-card"></i>
                </div>
                <div>
                    <h4>Informasi Profil</h4>
                    <p>Perbarui data pengguna sistem</p>
                </div>
            </div>

            @if (session('status') === 'profile-updated')
                <div class="profile-success">
                    <i class="fas fa-check-circle"></i>
                    Profil berhasil diperbarui.
                </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                <div class="profile-form-group">
                    <label for="name">Nama</label>
                    <div class="profile-input-wrap">
                        <i class="fas fa-user"></i>
                        <input id="name" name="name" type="text" class="profile-input"
                            value="{{ old('name', auth()->user()->name) }}" required autofocus>
                    </div>

                    @error('name')
                        <div class="profile-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="profile-form-group">
                    <label for="unit_kerja">Unit Kerja</label>
                    <div class="profile-input-wrap">
                        <i class="fas fa-id-badge"></i>
                        <input id="unit_kerja" name="unit_kerja" type="text" class="profile-input-unit-kerja"
                            value="{{ old('unit_kerja', auth()->user()->unit_kerja) }}" required readonly>
                    </div>

                    @error('unit_kerja')
                        <div class="profile-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="profile-form-group">
                    <label for="nip">NIP</label>
                    <div class="profile-input-wrap">
                        <i class="fas fa-id-badge"></i>
                        <input id="nip" name="nip" type="text" class="profile-input"
                            value="{{ old('nip', auth()->user()->nip) }}" required>
                    </div>

                    @error('nip')
                        <div class="profile-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="profile-form-group">
                    <label for="email">Email</label>
                    <div class="profile-input-wrap">
                        <i class="fas fa-envelope"></i>
                        <input id="email" name="email" type="email" class="profile-input"
                            value="{{ old('email', auth()->user()->email) }}" required>
                    </div>

                    @error('email')
                        <div class="profile-error">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="profile-btn">
                    <i class="fas fa-save"></i>
                    Simpan Perubahan Profil
                </button>
            </form>
        </div>

        <div class="profile-card">
            <div class="profile-card-header">
                <div class="profile-icon-box">
                    <i class="fas fa-lock"></i>
                </div>
                <div>
                    <h4>Ubah Password</h4>
                    <p>Gunakan password yang aman</p>
                </div>
            </div>

            @if (session('status') === 'password-updated')
                <div class="profile-success">
                    <i class="fas fa-check-circle"></i>
                    Password berhasil diperbarui.
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('PUT')

                <div class="profile-form-group">
                    <label for="current_password">Password Saat Ini</label>
                    <div class="profile-input-wrap">
                        <i class="fas fa-key"></i>
                        <input id="current_password" name="current_password" type="password" class="profile-input"
                            autocomplete="current-password" required>
                    </div>

                    @error('current_password', 'updatePassword')
                        <div class="profile-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="profile-form-group">
                    <label for="password">Password Baru</label>
                    <div class="profile-input-wrap">
                        <i class="fas fa-lock"></i>
                        <input id="password" name="password" type="password" class="profile-input"
                            autocomplete="new-password" required>
                    </div>

                    @error('password', 'updatePassword')
                        <div class="profile-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="profile-form-group">
                    <label for="password_confirmation">Konfirmasi Password Baru</label>
                    <div class="profile-input-wrap">
                        <i class="fas fa-check-circle"></i>
                        <input id="password_confirmation" name="password_confirmation" type="password" class="profile-input"
                            autocomplete="new-password" required>
                    </div>

                    @error('password_confirmation', 'updatePassword')
                        <div class="profile-error">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="profile-btn">
                    <i class="fas fa-key"></i>
                    Perbarui Password
                </button>
            </form>
        </div>
    </div>
@endsection
