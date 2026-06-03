@extends('template.back')

@section('konten')
    <style>
        .hasil-wrapper {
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

        .patient-header {
            background: #ffffff;
            border-radius: 20px;
            padding: 20px;
            border: 2px dashed #a855f7;
            margin-bottom: 20px;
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

        /* Stepper / Alur */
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
            right: 18px;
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
            width: 78px;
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

        .step.done,
        .step.active {
            background: #6d28d9;
            color: #ffffff;
            border-color: #6d28d9;
        }

        .step-label {
            font-size: 11px;
            font-weight: 700;
            color: #94a3b8;
            text-align: center;
            line-height: 1.3;
        }

        .step-label.done,
        .step-label.active {
            color: #6d28d9;
        }

        .section-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 25px 20px;
            margin-bottom: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        }

        .status-icon-container {
            display: flex;
            justify-content: center;
            margin-bottom: 10px;
        }

        .status-icon {
            width: 78px;
            height: 78px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            border: 4px solid transparent;
        }

        .status-icon.aman {
            background: #dcfce7;
            color: #16a34a;
            border-color: #bbf7d0;
        }

        .status-icon.berisiko {
            background: #fee2e2;
            color: #dc2626;
            border-color: #fecaca;
        }

        .status-title {
            text-align: center;
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .status-text {
            text-align: center;
            font-size: 32px;
            font-weight: 900;
            margin-bottom: 10px;
        }

        .status-text.aman {
            color: #16a34a;
        }

        .status-text.berisiko {
            color: #dc2626;
        }

        .status-desc {
            text-align: center;
            font-size: 12px;
            color: #64748b;
            line-height: 1.5;
            padding: 0 10px;
        }

        .egfr-box {
            border: 1.5px solid #f1f5f9;
            border-radius: 16px;
            padding: 20px;
            position: relative;
        }

        .egfr-box h6 {
            font-size: 11px;
            font-weight: 800;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .egfr-val-container {
            display: flex;
            align-items: baseline;
            gap: 8px;
            margin-bottom: 15px;
        }

        .egfr-val {
            font-size: 42px;
            font-weight: 900;
            color: #4c1d95;
            line-height: 1;
        }

        .egfr-unit {
            font-size: 12px;
            color: #475569;
            font-weight: 600;
        }

        .kdigo-badge {
            display: inline-block;
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
        }

        .kdigo-aman {
            background: #f0fdf4;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }

        .kdigo-awas {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .kdigo-bahaya {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .summary-title {
            font-size: 16px;
            font-weight: 800;
            color: #4c1d95;
            margin-bottom: 20px;
        }

        .summary-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 14px;
            font-size: 13px;
            color: #475569;
            font-weight: 500;
            border-bottom: 1px solid #f8fafc;
            padding-bottom: 15px;
        }

        .summary-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .summary-ans {
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .ans-no {
            color: #16a34a;
        }

        .ans-yes {
            color: #dc2626;
        }

        .rekomendasi-box {
            background: #f5f3ff;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 20px;
            display: flex;
            gap: 15px;
            border: 1px solid #ddd6fe;
        }

        .rekomendasi-box.danger {
            background: #fef2f2;
            border: 1px solid #fecaca;
        }

        .rek-icon {
            color: #6d28d9;
            font-size: 20px;
            margin-top: 2px;
        }

        .rekomendasi-box.danger .rek-icon,
        .rekomendasi-box.danger .rek-content h6 {
            color: #dc2626;
        }

        .rek-content h6 {
            font-size: 15px;
            font-weight: 800;
            color: #4c1d95;
            margin-bottom: 8px;
        }

        .rek-content p {
            font-size: 13px;
            color: #64748b;
            line-height: 1.6;
            margin: 0;
        }

        .action-buttons {
            display: flex;
            gap: 12px;
            left: 20px;
            right: 20px;
            bottom: 20px;
            z-index: 20;
        }

        .btn-pdf {
            flex: 1;
            background: #ffffff;
            color: #6d28d9;
            border: 2px solid #6d28d9;
            padding: 16px;
            border-radius: 14px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
        }

        .btn-selesai {
            flex: 1;
            background: #6d28d9;
            color: #ffffff;
            border: 2px solid #6d28d9;
            padding: 16px;
            border-radius: 14px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
        }

        .btn-pdf:hover,
        .btn-selesai:hover {
            text-decoration: none;
        }
    </style>

    @php
        $nilaiEgfr = $skrining->nilai_egfr;

        $adaFaktorRisiko =
            (int) $skrining->riwayat_alergi_kontras === 1 ||
            (int) $skrining->reaksi_alergi_berat === 1 ||
            (int) $skrining->riwayat_asma === 1 ||
            (int) $skrining->riwayat_penyakit_ginjal === 1;

        $egfrBerisiko = !is_null($nilaiEgfr) && (int) $nilaiEgfr < 45;

        $statusAkhir = $skrining->status_aman ?: ($adaFaktorRisiko || $egfrBerisiko ? 'Berisiko' : 'Aman');
        $statusClass = $statusAkhir === 'Aman' ? 'aman' : 'berisiko';

        $bgClass = 'kdigo-aman';

        if (!is_null($nilaiEgfr)) {
            if ((int) $nilaiEgfr < 30) {
                $bgClass = 'kdigo-bahaya';
            } elseif ((int) $nilaiEgfr < 60) {
                $bgClass = 'kdigo-awas';
            }
        }

        $kategoriKdigo = $skrining->kategori_kdigo ?? 'Belum dihitung';

        $pertanyaan = [
            'Riwayat alergi media kontras?' => $skrining->riwayat_alergi_kontras,
            'Riwayat alergi berat (anafilaksis)?' => $skrining->reaksi_alergi_berat,
            'Riwayat asma?' => $skrining->riwayat_asma,
            'Riwayat penyakit ginjal?' => $skrining->riwayat_penyakit_ginjal,
        ];
    @endphp

    <div class="hasil-wrapper">
        <a href="{{ route('skrining.hitung-egfr', $skrining->id) }}" class="back-btn">
            <i class="fas fa-arrow-left"></i> Kembali ke Hitung eGFR
        </a>

        <div class="patient-header">
            <h5>{{ $pasien->nama_lengkap }}</h5>
            <p>
                RM: {{ $pasien->nomor_rm }}
                &bull; {{ $pasien->jenis_kelamin }}
                &bull; {{ $pasien->usia }}
            </p>
            <p>{{ $pasien->tinggi_badan }} cm &bull; {{ $pasien->berat_badan }} kg</p>
        </div>

        {{-- Stepper: berhenti di step 3 --}}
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
                <div class="step active">3</div>
                <div class="step-label active">Hasil</div>
            </div>
        </div>

        <div class="section-card" style="margin-top: 24px;">
            <div class="status-icon-container">
                <div class="status-icon {{ $statusClass }}">
                    <i class="fas {{ $statusAkhir === 'Aman' ? 'fa-shield-alt' : 'fa-exclamation-triangle' }}"></i>
                </div>
            </div>

            <div class="status-title">Status Skrining</div>

            <div class="status-text {{ $statusClass }}">
                {{ $statusAkhir }}
            </div>

            <div class="status-desc">
                @if ($statusAkhir === 'Aman')
                    Pasien aman untuk pemberian media kontras sesuai prosedur standar.
                @else
                    Pasien berisiko mengalami reaksi kontras atau gangguan ginjal. Diperlukan tindakan pencegahan.
                @endif
            </div>
        </div>

        <div class="section-card">
            <div class="egfr-box">
                <i class="fas fa-tachometer-alt"
                    style="position: absolute; right: 20px; top: 20px; font-size: 20px; color: #6d28d9;"></i>

                <h6>Hasil eGFR</h6>

                <div class="egfr-val-container">
                    <div class="egfr-val">
                        {{ $nilaiEgfr !== null ? $nilaiEgfr : '-' }}
                    </div>

                    <div class="egfr-unit">mL/min/1.73 m²</div>
                </div>

                <div class="kdigo-badge {{ $bgClass }}">
                    Kategori (KDIGO 2024)<br>
                    <span style="font-weight: 500;">{{ $kategoriKdigo }}</span>
                </div>
            </div>
        </div>

        <h4 class="summary-title">Ringkasan Hasil Skrining</h4>

        <div class="section-card">
            <div class="summary-list">
                @foreach ($pertanyaan as $tanya => $jawab)
                    <div class="summary-item">
                        <span>{{ $loop->iteration }}. {{ $tanya }}</span>

                        @if ((int) $jawab === 1)
                            <span class="summary-ans ans-yes">
                                Ya <i class="fas fa-times-circle"></i>
                            </span>
                        @else
                            <span class="summary-ans ans-no">
                                Tidak <i class="fas fa-check-circle"></i>
                            </span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rekomendasi-box {{ $statusAkhir === 'Berisiko' ? 'danger' : '' }}">
            <div class="rek-icon">
                <i class="fas {{ $statusAkhir === 'Aman' ? 'fa-info-circle' : 'fa-exclamation-circle' }}"></i>
            </div>

            <div class="rek-content">
                <h6>{{ $statusAkhir === 'Aman' ? 'Rekomendasi' : 'Rekomendasi Penting' }}</h6>

                @if ($statusAkhir === 'Aman')
                    <p>
                        Pasien dapat diberikan media kontras iodinasi sesuai prosedur standar.
                        Pastikan hidrasi adekuat dan pemantauan rutin sesuai kebijakan instalasi radiologi setempat.
                    </p>
                @else
                    <p>
                        1. Konsultasikan dengan Dokter Spesialis Radiologi atau DPJP.<br>
                        2. Tunda pemeriksaan atau gunakan media kontras alternatif jika memungkinkan.<br>
                        3. Berikan premedikasi sesuai protokol jika terdapat riwayat alergi atau reaksi berat.<br>
                        4. Pastikan hidrasi adekuat sebelum dan sesudah tindakan.
                    </p>
                @endif
            </div>
        </div>

        <div class="action-buttons">
            <a href="{{ route('skrining.export-pdf', $skrining->id) }}" class="btn-pdf">
                <i class="far fa-file-pdf"></i> Simpan PDF
            </a>

            <a href="{{ route('skrining.rekomendasi', $skrining->id) }}" class="btn-selesai">
                Selesai
            </a>
        </div>
    </div>
@endsection
