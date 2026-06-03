<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Hasil Skrining Media Kontras</title>

    <style>
        @page {
            margin: 20px 24px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1f2937;
            background: #f4f6fc;
        }

        .outer-shell {
            width: 100%;
            border-collapse: collapse;
        }

        .outer-shell td {
            vertical-align: top;
        }

        .content-shell {
            width: 92%;
            border-collapse: collapse;
        }

        .content-shell td {
            padding: 0;
            vertical-align: top;
        }

        .spacer {
            height: 14px;
            line-height: 14px;
            font-size: 0;
        }

        .top-header {
            width: 100%;
            background: #5623a8;
            color: #ffffff;
            padding: 20px 24px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            border: none;
            padding: 0;
            vertical-align: top;
        }

        .top-title {
            font-size: 19px;
            font-weight: bold;
            letter-spacing: 0.8px;
            margin: 0;
            color: #ffffff;
        }

        .top-subtitle {
            font-size: 12px;
            color: #ddd6fe;
            margin-top: 6px;
        }

        .meta-print {
            text-align: right;
            font-size: 10px;
            color: #ede9fe;
            line-height: 1.5;
            white-space: nowrap;
        }

        .card {
            width: 100%;
            background: #ffffff;
            border: 1px solid #e5e7eb;
        }

        .card-title {
            background: #f3f0ff;
            color: #4c1d95;
            font-size: 13px;
            font-weight: bold;
            padding: 10px 14px;
            border-bottom: 1px solid #ddd6fe;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        .card-body {
            padding: 12px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .data-table th {
            width: 30%;
            background: #f8fafc;
            color: #475569;
            text-align: left;
            font-weight: bold;
            border: 1px solid #e5e7eb;
            padding: 9px 10px;
        }

        .data-table td {
            width: 70%;
            border: 1px solid #e5e7eb;
            padding: 9px 10px;
            color: #1f2937;
        }

        .status-box {
            width: 100%;
            text-align: center;
            padding: 24px 20px;
            border: 2px solid;
            background: #ffffff;
        }

        .status-box.aman {
            background: #ecfdf5;
            border-color: #86efac;
        }

        .status-box.berisiko {
            background: #fef2f2;
            border-color: #fca5a5;
        }

        .status-label {
            font-size: 10px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .status-text {
            font-size: 36px;
            font-weight: bold;
            line-height: 1;
            margin-bottom: 10px;
        }

        .status-text.aman {
            color: #16a34a;
        }

        .status-text.berisiko {
            color: #dc2626;
        }

        .status-desc {
            font-size: 12px;
            color: #475569;
            line-height: 1.55;
        }

        .egfr-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .egfr-table td {
            border: none;
            vertical-align: top;
            padding: 0;
        }

        .egfr-left {
            width: 35%;
            padding-right: 10px;
        }

        .egfr-right {
            width: 65%;
            padding-left: 10px;
        }

        .egfr-label {
            font-size: 11px;
            font-weight: bold;
            color: #475569;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .egfr-number {
            font-size: 46px;
            font-weight: bold;
            color: #4c1d95;
            line-height: 1;
            margin-bottom: 6px;
        }

        .egfr-unit {
            font-size: 11px;
            color: #64748b;
        }

        .kdigo-title {
            font-size: 12px;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 8px;
        }

        .kdigo-pill {
            display: inline-block;
            padding: 8px 10px;
            font-weight: bold;
            border: 1px solid #86efac;
            background: #f0fdf4;
            color: #15803d;
        }

        .kdigo-pill.warning {
            background: #fffbeb;
            border-color: #fde68a;
            color: #b45309;
        }

        .kdigo-pill.danger {
            background: #fef2f2;
            border-color: #fecaca;
            color: #b91c1c;
        }

        .kreatinin-text {
            margin-top: 16px;
            font-size: 12px;
            color: #1f2937;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .summary-table th {
            background: #5623a8;
            color: #ffffff;
            padding: 10px;
            text-align: left;
            border: 1px solid #5623a8;
            font-size: 12px;
        }

        .summary-table td {
            padding: 10px;
            border: 1px solid #e5e7eb;
            font-size: 12px;
            vertical-align: top;
        }

        .summary-table tr:nth-child(even) td {
            background: #f8fafc;
        }

        .question-col {
            width: 74%;
        }

        .answer-col {
            width: 26%;
        }

        .answer-yes {
            color: #dc2626;
            font-weight: bold;
        }

        .answer-no {
            color: #16a34a;
            font-weight: bold;
        }

        .recommendation {
            padding: 13px 14px;
            border: 1px solid #ddd6fe;
            background: #f5f3ff;
            color: #475569;
            line-height: 1.65;
        }

        .recommendation.danger {
            background: #fef2f2;
            border-color: #fca5a5;
        }

        .recommendation-title {
            font-size: 14px;
            font-weight: bold;
            color: #4c1d95;
            margin-bottom: 8px;
        }

        .recommendation.danger .recommendation-title {
            color: #dc2626;
        }

        .footer {
            margin-top: 6px;
            padding-top: 10px;
            border-top: 1px solid #e5e7eb;
            text-align: right;
            font-size: 10px;
            color: #94a3b8;
        }
    </style>
</head>

<body>
    @php
        $nilaiEgfrNumber = is_null($nilaiEgfr) ? null : (int) $nilaiEgfr;

        $kdigoClass = '';
        if (!is_null($nilaiEgfrNumber)) {
            if ($nilaiEgfrNumber < 30) {
                $kdigoClass = 'danger';
            } elseif ($nilaiEgfrNumber < 60) {
                $kdigoClass = 'warning';
            }
        }
    @endphp

    <table class="outer-shell" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center">
                <table class="content-shell" cellpadding="0" cellspacing="0">

                    <tr>
                        <td>
                            <div class="top-header">
                                <table class="header-table">
                                    <tr>
                                        <td style="width: 72%;">
                                            <div class="top-title">HASIL SKRINING MEDIA KONTRAS</div>
                                            <div class="top-subtitle">Sistem Pemantauan Pasien Kontras Radiologi</div>
                                        </td>
                                        <td style="width: 28%;" class="meta-print">
                                            Dicetak pada<br>
                                            <strong>{{ now()->format('d-m-Y H:i') }}</strong>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </td>
                    </tr>

                    <tr><td class="spacer"></td></tr>

                    <tr>
                        <td>
                            <div class="card">
                                <div class="card-title">Identitas Pasien</div>
                                <div class="card-body">
                                    <table class="data-table">
                                        <tr>
                                            <th>Nama Pasien</th>
                                            <td>{{ $pasien->nama_lengkap }}</td>
                                        </tr>
                                        <tr>
                                            <th>Nomor RM</th>
                                            <td>{{ $pasien->nomor_rm }}</td>
                                        </tr>
                                        <tr>
                                            <th>Jenis Kelamin</th>
                                            <td>{{ $pasien->jenis_kelamin }}</td>
                                        </tr>
                                        <tr>
                                            <th>Usia</th>
                                            <td>{{ $pasien->usia }}</td>
                                        </tr>
                                        <tr>
                                            <th>Tinggi / Berat Badan</th>
                                            <td>{{ $pasien->tinggi_badan }} cm / {{ $pasien->berat_badan }} kg</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr><td class="spacer"></td></tr>

                    <tr>
                        <td>
                            <div class="status-box {{ $statusAkhir === 'Aman' ? 'aman' : 'berisiko' }}">
                                <div class="status-label">Status Skrining</div>

                                <div class="status-text {{ $statusAkhir === 'Aman' ? 'aman' : 'berisiko' }}">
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
                        </td>
                    </tr>

                    <tr><td class="spacer"></td></tr>

                    <tr>
                        <td>
                            <div class="card">
                                <div class="card-title">Hasil eGFR</div>
                                <div class="card-body">
                                    <table class="egfr-table">
                                        <tr>
                                            <td class="egfr-left">
                                                <div class="egfr-label">Nilai eGFR</div>
                                                <div class="egfr-number">{{ $nilaiEgfr ?? '-' }}</div>
                                                <div class="egfr-unit">mL/min/1.73 m²</div>
                                            </td>

                                            <td class="egfr-right">
                                                <div class="kdigo-title">Kategori KDIGO 2024</div>

                                                <span class="kdigo-pill {{ $kdigoClass }}">
                                                    {{ $skrining->kategori_kdigo ?? 'Belum dihitung' }}
                                                </span>

                                                <div class="kreatinin-text">
                                                    <strong>Kreatinin Serum:</strong>
                                                    {{ $skrining->kreatinin ?? '-' }} mg/dL
                                                </div>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr><td class="spacer"></td></tr>

                    <tr>
                        <td>
                            <div class="card">
                                <div class="card-title">Ringkasan Hasil Skrining</div>
                                <div class="card-body">
                                    <table class="summary-table">
                                        <thead>
                                            <tr>
                                                <th class="question-col">Pertanyaan</th>
                                                <th class="answer-col">Jawaban</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($pertanyaan as $tanya => $jawab)
                                                <tr>
                                                    <td>{{ $loop->iteration }}. {{ $tanya }}</td>
                                                    <td>
                                                        @if ((int) $jawab === 1)
                                                            <span class="answer-yes">Ya</span>
                                                        @else
                                                            <span class="answer-no">Tidak</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr><td class="spacer"></td></tr>

                    <tr>
                        <td>
                            <div class="card">
                                <div class="card-title">
                                    {{ $statusAkhir === 'Aman' ? 'Rekomendasi' : 'Rekomendasi Penting' }}
                                </div>
                                <div class="card-body">
                                    <div class="recommendation {{ $statusAkhir === 'Berisiko' ? 'danger' : '' }}">
                                        <div class="recommendation-title">
                                            {{ $statusAkhir === 'Aman' ? 'Rekomendasi' : 'Perhatian' }}
                                        </div>

                                        @if ($statusAkhir === 'Aman')
                                            Pasien dapat diberikan media kontras iodinasi sesuai prosedur standar.
                                            Pastikan hidrasi adekuat dan pemantauan rutin sesuai kebijakan instalasi radiologi setempat.
                                        @else
                                            1. Tunda pemeriksaan atau gunakan media kontras alternatif jika memungkinkan.<br>
                                            2. Berikan premedikasi sesuai protokol jika terdapat riwayat alergi atau reaksi berat.<br>
                                            3. Pastikan hidrasi adekuat sebelum dan sesudah tindakan.<br>
                                            4. Konsultasikan dengan Dokter Spesialis Radiologi atau DPJP.
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <div class="footer">
                                Dokumen ini dicetak otomatis melalui sistem skrining radiologi.
                            </div>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
