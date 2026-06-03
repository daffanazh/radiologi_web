<?php

namespace App\Exports;

use App\Models\Skrining;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;

class HasilSkriningPdfExport implements FromView
{
    protected $skrining;

    public function __construct(Skrining $skrining)
    {
        $this->skrining = $skrining;
    }

    public function view(): View
    {
        $skrining = $this->skrining;
        $pasien = $skrining->pasien;

        $nilaiEgfr = $skrining->nilai_egfr;

        $adaFaktorRisiko = (int) $skrining->riwayat_alergi_kontras === 1 || (int) $skrining->reaksi_alergi_berat === 1 || (int) $skrining->riwayat_asma === 1 || (int) $skrining->riwayat_penyakit_ginjal === 1;

        $egfrBerisiko = !is_null($nilaiEgfr) && (int) $nilaiEgfr < 45;

        $statusAkhir = $skrining->status_aman ?: ($adaFaktorRisiko || $egfrBerisiko ? 'Berisiko' : 'Aman');

        $pertanyaan = [
            'Riwayat alergi media kontras?' => $skrining->riwayat_alergi_kontras,
            'Riwayat alergi berat (anafilaksis)?' => $skrining->reaksi_alergi_berat,
            'Riwayat asma?' => $skrining->riwayat_asma,
            'Riwayat penyakit ginjal?' => $skrining->riwayat_penyakit_ginjal,
        ];

        return view('exports.hasil-skrining-pdf', compact('skrining', 'pasien', 'nilaiEgfr', 'statusAkhir', 'pertanyaan'));
    }
}
