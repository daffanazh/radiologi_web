@extends('template.back')
@section('konten')
    <style>
        .skrining-wrapper {
            padding: 20px;
            background: #f8f9fe;
            min-height: 100vh;
            padding-bottom: 120px;
            /* Memberi ruang agar tombol tidak tertutup */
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

        /* Stepper - Perbaikan Garis & Posisi */
        .stepper-container {
            position: relative;
            display: flex;
            justify-content: space-between;
            margin: 10px 10px;
        }

        .step-line {
            position: absolute;
            top: 18px;
            left: 0;
            right: 0;
            height: 3px;
            background: #e2e8f0;
            z-index: 1;
        }

        .step {
            width: 35px;
            height: 35px;
            background: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            color: #94a3b8;
            z-index: 2;
            border: 3px solid #e2e8f0;
        }

        .step.active {
            background: #6d28d9;
            color: white;
            border-color: #6d28d9;
        }

        .step-labels {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            font-weight: 700;
            color: #94a3b8;
            margin-bottom: 30px;
            padding: 0 5px;
        }

        .step-labels .active {
            color: #6d28d9;
        }

        /* Card Skrining */
        .question-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 15px;
            border: 1px solid #f1f5f9;
        }

        .question-card p {
            font-weight: 700;
            color: #1e1b4b;
            margin-bottom: 15px;
        }

        /* Radio */
        .radio-group {
            display: flex;
            gap: 20px;
        }

        .radio-item {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-weight: 600;
            color: #475569;
        }

        .radio-item input {
            accent-color: #6106bb;
            width: 18px;
            height: 18px;
        }

        /* Tombol Lanjut */
        .btn-next {
            width: 100%;
            background: #6d28d9;
            color: white;
            padding: 18px;
            border-radius: 16px;
            font-weight: 800;
            border: none;
            font-size: 16px;
            margin-top: 10px;
            box-shadow: 0 4px 12px rgba(109, 40, 217, 0.3);
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #6d28d9;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            margin-bottom: 20px;
        }
    </style>

    <div class="skrining-wrapper">
        <a href="{{ route('pasien.index') }}" class="back-btn">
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

        <div class="stepper-container">
            <div class="step-line"></div>
            <div class="step active">1</div>
            <div class="step">2</div>
            <div class="step">3</div>
        </div>
        <div class="step-labels">
            <span class="active">Skrining</span>
            <span>Hitung eGFR</span>
            <span>Hasil</span>
        </div>

        <h4 style="font-weight: 800; color: #1e1b4b;">Skrining Keamanan Media Kontras</h4>
        <p style="font-size: 13px; color: #64748b; margin-bottom: 20px;">Jawab setiap pertanyaan berikut dengan sesuai
            kondisi pasien.</p>

        <form action="{{ route('skrining.store', $pasien->id) }}" method="POST">
            @csrf

            @foreach (['riwayat_alergi_kontras' => '1. Apakah pasien memiliki riwayat alergi terhadap media kontras?', 'reaksi_alergi_berat' => '2. Apakah pernah mengalami reaksi alergi berat (anafilaksis)?', 'riwayat_asma' => '3. Apakah memiliki riwayat asma?', 'riwayat_penyakit_ginjal' => '4. Apakah memiliki riwayat penyakit ginjal?'] as $key => $q)
                <div class="question-card">
                    <p>{{ $q }} <i class="fas fa-info-circle" style="color: #cbd5e1;"></i></p>
                    <div class="radio-group">
                        <label class="radio-item">
                            <input type="radio" name="{{ $key }}" value="1"
                                {{ isset($skrining) && $skrining->$key == 1 ? 'checked' : '' }}>
                            Ya
                        </label>

                        <label class="radio-item">
                            <input type="radio" name="{{ $key }}" value="0"
                                {{ !isset($skrining) || (isset($skrining) && $skrining->$key == 0) ? 'checked' : '' }}>
                            Tidak
                        </label>
                    </div>
                </div>
            @endforeach

            @if (isset($skrining))
                <button type="submit" class="btn-next" style="background: #10b981;">
                    Perbarui & Lanjut ke Hitung eGFR <i class="fas fa-sync-alt ml-2"></i>
                </button>
            @else
                <button type="submit" class="btn-next">
                    Simpan & Lanjut ke Hitung eGFR <i class="fas fa-chevron-right ml-2"></i>
                </button>
            @endif
        </form>
    </div>
@endsection
