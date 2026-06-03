@extends('template.back')

@section('konten')
    <style>
        .egfr-wrapper {
            padding: 20px;
            background: #f8f9fe;
            min-height: 100vh;
            padding-bottom: 120px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #6d28d9;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
            margin-bottom: 20px;
        }

        .back-btn:hover {
            color: #6d28d9;
            text-decoration: none;
        }

        /* Header Pasien */
        .patient-header {
            background: #ffffff;
            border-radius: 20px;
            padding: 20px;
            border: 2px dashed #a855f7;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
        }

        .patient-header h5 {
            font-weight: 800;
            color: #1e1b4b;
            margin-bottom: 5px;
        }

        .patient-header p {
            font-size: 13px;
            color: #64748b;
            margin: 0;
        }

        .patient-header-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 6px;
        }

        .patient-header-top h5 {
            margin-bottom: 0;
        }

        .edit-patient-link {
            font-size: 11px;
            font-weight: 800;
            color: #6d28d9;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            white-space: nowrap;
        }

        .edit-patient-link:hover {
            color: #5b21b6;
            text-decoration: none;
        }

        /* Stepper */
        .stepper-container {
            position: relative;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 8px 10px 8px 10px;
        }

        .step-line {
            position: absolute;
            top: 18px;
            left: 18px;
            right: 18px;
            height: 3px;
            background: #e2e8f0;
            z-index: 1;
        }

        .step-line-progress {
            position: absolute;
            top: 18px;
            left: 18px;
            width: calc(50% - 18px);
            height: 3px;
            background: #6d28d9;
            z-index: 1;
        }

        .step-item {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 70px;
        }

        .step {
            width: 36px;
            height: 36px;
            background: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            color: #94a3b8;
            border: 3px solid #e2e8f0;
            margin-bottom: 8px;
        }

        .step.done {
            background: #6d28d9;
            color: #ffffff;
            border-color: #6d28d9;
        }

        .step.active {
            background: #ffffff;
            color: #94a3b8;
            border-color: #cbd5e1;
        }

        .step-label {
            font-size: 11px;
            font-weight: 700;
            color: #94a3b8;
            text-align: center;
            line-height: 1.3;
        }

        .step-label.done {
            color: #6d28d9;
        }

        .step-label.active {
            color: #94a3b8;
        }

        /* Card */
        .section-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 20px;
            margin-top: 22px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        }

        .section-title {
            font-size: 13px;
            font-weight: 800;
            color: #6d28d9;
            text-transform: uppercase;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
            letter-spacing: 0.5px;
        }

        .section-subtitle {
            font-size: 13px;
            color: #64748b;
            margin-top: -10px;
            margin-bottom: 18px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            font-size: 12px;
            font-weight: 700;
            color: #475569;
            margin-bottom: 8px;
            display: block;
        }

        .input-with-unit {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-with-unit input {
            width: 100%;
            border-radius: 14px;
            border: 1.5px solid #e2e8f0;
            padding: 15px 16px;
            padding-right: 78px;
            font-size: 16px;
            font-weight: 700;
            color: #1e1b4b;
            background: #f8fafc;
        }

        .input-with-unit input:focus {
            border-color: #6d28d9;
            outline: none;
            background: #ffffff;
        }

        .unit-label {
            position: absolute;
            right: 16px;
            font-size: 14px;
            font-weight: 700;
            color: #64748b;
            pointer-events: none;
        }

        .patient-readonly-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 16px;
        }

        .readonly-col label {
            font-size: 12px;
            font-weight: 700;
            color: #475569;
            margin-bottom: 8px;
            display: block;
        }

        .readonly-info-box {
            width: 100%;
            min-height: 54px;
            background: #f1f5f9;
            color: #94a3b8;
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            padding: 13px 12px;
            font-size: 13px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            pointer-events: none;
            user-select: none;
            cursor: not-allowed;
        }

        .readonly-info-box i,
        .readonly-info-box span {
            color: #94a3b8;
        }

        .btn-calc {
            width: 100%;
            background: #6d28d9;
            color: #ffffff;
            padding: 16px;
            border-radius: 14px;
            font-weight: 800;
            border: none;
            font-size: 15px;
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 4px 12px rgba(109, 40, 217, 0.25);
        }

        .btn-calc:hover {
            background: #a855f7;
        }

        .error-text {
            margin-top: 6px;
            font-size: 12px;
            color: #ef4444;
        }
    </style>

    @php
        $umurPasien = \Carbon\Carbon::parse($pasien->tanggal_lahir)->age;
    @endphp

    <div class="egfr-wrapper">
        <a href="{{ route('skrining.create', $pasien->id) }}" class="back-btn">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar
        </a>

        <div class="patient-header">
            <div class="patient-header-top">
                <h5>{{ $pasien->nama_lengkap }}</h5>

                <a href="{{ route('pasien.edit', $pasien->id) }}" class="edit-patient-link">
                    <i class="fas fa-pen"></i>
                    Ubah Data
                </a>
            </div>

            <p>
                RM: {{ $pasien->nomor_rm }}
                &bull; {{ $pasien->jenis_kelamin }}
                &bull; {{ $pasien->usia }}
            </p>
            <p>{{ $pasien->tinggi_badan }} cm &bull; {{ $pasien->berat_badan }} kg</p>
        </div>

        {{-- Stepper: berhenti di step 2 --}}
        <div class="stepper-container">
            <div class="step-line"></div>
            <div class="step-line-progress"></div>

            <div class="step-item">
                <div class="step done">1</div>
                <div class="step-label done">Skrining</div>
            </div>

            <div class="step-item">
                <div class="step done">2</div>
                <div class="step-label done">Hitung eGFR</div>
            </div>

            <div class="step-item">
                <div class="step">3</div>
                <div class="step-label">Hasil</div>
            </div>
        </div>

        <div class="section-card">
            <div class="section-title">
                <i class="fas fa-flask"></i> Input Laboratorium
            </div>

            <div class="section-subtitle">
                Masukkan nilai kreatinin serum untuk menghitung eGFR pasien.
            </div>

            <form action="{{ route('skrining.store-egfr', $skrining->id) }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Kreatinin Serum (SCr) *</label>
                    <div class="input-with-unit">
                        <input
                            type="number"
                            step="0.01"
                            name="kreatinin"
                            value="{{ old('kreatinin', $skrining->kreatinin) }}"
                            placeholder="1.10"
                            required
                        >
                        <span class="unit-label">mg/dL</span>
                    </div>
                    @error('kreatinin')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="patient-readonly-row">
                    <div class="readonly-col">
                        <label>Umur</label>
                        <div class="readonly-info-box">
                            <i class="fas fa-birthday-cake"></i>
                            <span>{{ $umurPasien }} tahun</span>
                        </div>
                    </div>

                    <div class="readonly-col">
                        <label>Jenis Kelamin</label>
                        <div class="readonly-info-box">
                            @if ($pasien->jenis_kelamin === 'Laki-laki')
                                <i class="fas fa-mars"></i>
                            @else
                                <i class="fas fa-venus"></i>
                            @endif
                            <span>{{ $pasien->jenis_kelamin }}</span>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-calc">
                    <i class="fas fa-calculator"></i> Hitung eGFR
                </button>
            </form>
        </div>
    </div>
@endsection
