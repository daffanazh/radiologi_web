@extends('template.back')

@section('konten')
    <style>
        .rekomendasi-wrapper {
            min-height: 100vh;
            background: #f4f6fc;
            padding: 18px 14px 110px 14px;
        }

        .rekom-card {
            background: #ffffff;
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 14px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
            border: 1px solid #eef2ff;
        }

        .rekom-card-primary {
            background: linear-gradient(135deg, #6d28d9, #7c3aed);
            color: #ffffff;
            border-radius: 10px;
            padding: 18px 16px;
            margin-bottom: 14px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(109, 40, 217, 0.22);
        }

        .rekom-card-primary::after {
            content: "\f0fa";
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            position: absolute;
            right: 10px;
            bottom: -18px;
            font-size: 76px;
            color: rgba(255, 255, 255, 0.13);
            transform: rotate(10deg);
        }

        .rekom-primary-title {
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 8px;
            position: relative;
            z-index: 2;
        }

        .rekom-primary-desc {
            font-size: 13px;
            line-height: 1.55;
            margin: 0;
            opacity: 0.88;
            position: relative;
            z-index: 2;
            max-width: 85%;
        }

        .rekom-title-row {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 14px;
        }

        .rekom-icon {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            background: #f3f0ff;
            color: #6d28d9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            flex-shrink: 0;
        }

        .rekom-title {
            margin: 0;
            font-size: 14px;
            color: #6d28d9;
            font-weight: 800;
        }

        .rekom-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .rekom-list li {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            font-size: 13px;
            color: #1f2937;
            line-height: 1.5;
            margin-bottom: 9px;
        }

        .rekom-list li:last-child {
            margin-bottom: 0;
        }

        .rekom-list li i {
            color: #6d28d9;
            font-size: 11px;
            margin-top: 4px;
            flex-shrink: 0;
        }

        .danger-alert {
            background: #fff7f7;
            color: #dc2626;
            border-radius: 6px;
            padding: 9px 10px;
            font-size: 12px;
            line-height: 1.5;
            margin-bottom: 10px;
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }

        .danger-alert i {
            margin-top: 3px;
            flex-shrink: 0;
        }

        .safe-card {
            background: linear-gradient(135deg, #6d28d9, #7c3aed);
            color: #ffffff;
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 14px;
        }

        .safe-title {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .safe-desc {
            font-size: 13px;
            line-height: 1.55;
            opacity: 0.88;
            margin: 0;
        }

        .edu-card {
            background: #eef4ff;
            border: 1px solid #dbeafe;
            border-radius: 10px;
            padding: 14px;
            margin-bottom: 18px;
        }

        .edu-check-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            padding: 11px 10px;
            margin-bottom: 9px;
            font-size: 13px;
            color: #475569;
            line-height: 1.45;
        }

        .edu-check-item:last-child {
            margin-bottom: 0;
        }

        .edu-check-item input {
            width: 17px;
            height: 17px;
            margin-top: 1px;
            accent-color: #6d28d9;
            flex-shrink: 0;
            cursor: pointer;
        }

        .edu-check-item label {
            margin: 0;
            cursor: pointer;
            flex: 1;
        }

        .btn-confirm-wrapper {
    position: relative;
    left: auto;
    right: auto;
    bottom: auto;
    z-index: auto;
    margin-top: 18px;
    margin-bottom: 100px;
}
        .btn-confirm {
            width: 100%;
            border: none;
            border-radius: 8px;
            padding: 16px;
            background: #6d28d9;
            color: #ffffff;
            font-size: 13px;
            font-weight: 800;
            box-shadow: 0 10px 25px rgba(109, 40, 217, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .btn-confirm:disabled {
            background: #cbd5e1;
            color: #f8fafc;
            box-shadow: none;
            cursor: not-allowed;
            opacity: 0.9;
        }

        .btn-confirm:not(:disabled):active {
            transform: scale(0.98);
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #6d28d9;
            font-weight: 700;
            font-size: 13px;
            text-decoration: none;
            margin-bottom: 14px;
        }

        .back-link:hover {
            text-decoration: none;
            color: #6d28d9;
        }
    </style>

    <div class="rekomendasi-wrapper">
        <a href="{{ route('skrining.hasil', $skrining->id) }}" class="back-link">
            <i class="fas fa-arrow-left"></i>
            Kembali ke Hasil
        </a>

        <div class="rekom-card-primary">
            <div class="rekom-primary-title">Persiapan Kontras</div>
            <p class="rekom-primary-desc">
                Panduan verifikasi klinis untuk memastikan persiapan pasien sebelum tindakan radiologi.
            </p>
        </div>

        <div class="rekom-card">
            <div class="rekom-title-row">
                <div class="rekom-icon">
                    <i class="fas fa-utensils"></i>
                </div>
                <h5 class="rekom-title">Instruksi Diet</h5>
            </div>

            <ul class="rekom-list">
                <li>
                    <i class="fas fa-check-circle"></i>
                    <span>Puasa 4–6 jam sebelum tindakan.</span>
                </li>
                <li>
                    <i class="fas fa-check-circle"></i>
                    <span>Konsumsi makanan ringan diperbolehkan 6 jam sebelumnya.</span>
                </li>
                <li>
                    <i class="fas fa-check-circle"></i>
                    <span>Hindari kafein dan minuman bersoda sebelum pemeriksaan.</span>
                </li>
            </ul>
        </div>

        <div class="rekom-card">
    <div class="rekom-title-row">
        <div class="rekom-icon">
            <i class="fas fa-tint"></i>
        </div>
        <h5 class="rekom-title">Hidrasi</h5>
    </div>

    <ul class="rekom-list">
        <li style="display:block; margin-bottom: 12px;">
            <span>Protokol proteksi fungsi ginjal:</span>
        </li>
        <li>
            <i class="far fa-clock"></i>
            <span>Pastikan pasien mendapat hidrasi yang cukup sebelum dan sesudah pemeriksaan.</span>
        </li>
    </ul>
</div>

        <div class="rekom-card">
            <div class="rekom-title-row">
                <div class="rekom-icon">
                    <i class="fas fa-prescription-bottle-alt"></i>
                </div>
                <h5 class="rekom-title">Obat-obatan</h5>
            </div>

            <div class="danger-alert">
                <i class="fas fa-exclamation-triangle"></i>
                <span>PROTOKOL KHUSUS: Metformin</span>
            </div>

            <ul class="rekom-list">
                <li>
                    <i class="far fa-dot-circle"></i>
                    <span>Penghentian Metformin 48 jam jika terdapat riwayat gangguan ginjal.</span>
                </li>
                <li>
                    <i class="far fa-dot-circle"></i>
                    <span>Medikasi anti-hipertensi tetap dapat dilanjutkan.</span>
                </li>
            </ul>
        </div>

        <div class="rekom-card">
            <div class="rekom-title-row">
                <div class="rekom-icon">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <h5 class="rekom-title">Dokumen Wajib</h5>
            </div>

            <ul class="rekom-list">
                <li>
                    <i class="far fa-file-alt"></i>
                    <span>Hasil Laboratorium Kreatinin terbaru &lt; 30 hari.</span>
                </li>
                <li>
                    <i class="far fa-file-alt"></i>
                    <span>Surat rujukan dokter atau lembar order Radiologi.</span>
                </li>
                <li>
                    <i class="far fa-file-alt"></i>
                    <span>Identitas diri resmi KTP/Kartu Asuransi.</span>
                </li>
            </ul>
        </div>

        <div class="safe-card">
            <div class="safe-title">
                <i class="far fa-shield-alt"></i>
                <span>Keamanan Pasien</span>
            </div>
            <p class="safe-desc">
                Perawat telah melakukan edukasi dan verifikasi keamanan pasien sebelum pemberian media kontras.
            </p>
        </div>

        <form action="{{ route('skrining.konfirmasi-edukasi', $skrining->id) }}" method="POST" id="educationForm">
            @csrf

            <div class="edu-card">
                <div class="rekom-title-row">
                    <div class="rekom-icon">
                        <i class="far fa-check-square"></i>
                    </div>
                    <h5 class="rekom-title">Dokumentasi Edukasi</h5>
                </div>

                <div class="edu-check-item">
                    <input type="checkbox" class="edu-check" id="edu1">
                    <label for="edu1">Edukasi diet telah diberikan</label>
                </div>

                <div class="edu-check-item">
                    <input type="checkbox" class="edu-check" id="edu2">
                    <label for="edu2">Edukasi hidrasi telah dijelaskan</label>
                </div>

                <div class="edu-check-item">
                    <input type="checkbox" class="edu-check" id="edu3">
                    <label for="edu3">Informasi obat/metformin telah disampaikan</label>
                </div>

                <div class="edu-check-item">
                    <input type="checkbox" class="edu-check" id="edu4">
                    <label for="edu4">Pasien memahami persiapan pemeriksaan</label>
                </div>
            </div>

            <div class="btn-confirm-wrapper">
                <button type="submit" class="btn-confirm" id="btnConfirm" disabled>
                    <i class="far fa-check-circle"></i>
                    Konfirmasi Edukasi
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const checks = document.querySelectorAll('.edu-check');
            const btnConfirm = document.getElementById('btnConfirm');

            function checkAllEducation() {
                const allChecked = Array.from(checks).every(function(checkbox) {
                    return checkbox.checked;
                });

                btnConfirm.disabled = !allChecked;
            }

            checks.forEach(function(checkbox) {
                checkbox.addEventListener('change', checkAllEducation);
            });

            checkAllEducation();
        });
    </script>
@endsection
