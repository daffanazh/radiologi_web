<?php

namespace App\Http\Controllers;

use App\Exports\HasilSkriningPdfExport;
use App\Models\Skrining;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Maatwebsite\Excel\Facades\Excel;
use RealRashid\SweetAlert\Facades\Alert;

class SkriningController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    // Di dalam SkriningController.php
    public function create(\App\Models\Pasien $pasien)
    {
        $skrining = \App\Models\Skrining::query()->where('pasien_id', $pasien->id)->latest()->first();

        return view('skrining.create', compact('pasien', 'skrining'));
    }

    public function store(Request $request, \App\Models\Pasien $pasien)
    {
        $request->validate([
            'riwayat_alergi_kontras' => 'required|boolean',
            'reaksi_alergi_berat' => 'required|boolean',
            'riwayat_asma' => 'required|boolean',
            'riwayat_penyakit_ginjal' => 'required|boolean',
        ]);

        $skrining = \App\Models\Skrining::updateOrCreate(
            ['pasien_id' => $pasien->id],

            [
                'riwayat_alergi_kontras' => $request->riwayat_alergi_kontras,
                'reaksi_alergi_berat' => $request->reaksi_alergi_berat,
                'riwayat_asma' => $request->riwayat_asma,
                'riwayat_penyakit_ginjal' => $request->riwayat_penyakit_ginjal,
                'status_tahap' => 'skrining',
            ],
        );

        return redirect()->route('skrining.hitung-egfr', $skrining->id);
    }

    /**
     * Display the specified resource.
     */
    public function show(Skrining $skrining)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Skrining $skrining)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Skrining $skrining)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Skrining $skrining)
    {
        //
    }

    public function egfr(\App\Models\Skrining $skrining)
    {
        $pasien = $skrining->pasien;

        return view('skrining.egfr', compact('skrining', 'pasien'));
    }

    public function storeEgfr(Request $request, Skrining $skrining)
    {
        $request->validate([
            'kreatinin' => ['required', 'numeric', 'min:0.1'],
        ]);

        $pasien = $skrining->pasien;

        if (!$pasien) {
            Alert::error('Gagal!', 'Data pasien tidak ditemukan.');
            return redirect()->route('pasien.index');
        }

        $scr = (float) $request->kreatinin;
        $umur = Carbon::parse($pasien->tanggal_lahir)->age;
        $jk = $pasien->jenis_kelamin;

        if ($umur < 1) {
            Alert::error('Gagal!', 'Umur pasien tidak valid untuk perhitungan eGFR.');
            return back()->withInput();
        }

        $multiplierJenisKelamin = $jk === 'Perempuan' ? 0.742 : 1;

        $egfr = 175 * pow($scr, -1.154) * pow($umur, -0.203) * $multiplierJenisKelamin;

        $egfrRounded = round($egfr);

        if ($egfrRounded >= 90) {
            $kategori = 'G1 - Normal / Tinggi';
        } elseif ($egfrRounded >= 60) {
            $kategori = 'G2 - Penurunan Ringan';
        } elseif ($egfrRounded >= 45) {
            $kategori = 'G3a - Ringan - Sedang';
        } elseif ($egfrRounded >= 30) {
            $kategori = 'G3b - Sedang - Berat';
        } elseif ($egfrRounded >= 15) {
            $kategori = 'G4 - Penurunan Berat';
        } else {
            $kategori = 'G5 - Gagal Ginjal';
        }

        $adaFaktorRisiko = (int) $skrining->riwayat_alergi_kontras === 1 || (int) $skrining->reaksi_alergi_berat === 1 || (int) $skrining->riwayat_asma === 1 || (int) $skrining->riwayat_penyakit_ginjal === 1;

        $egfrBerisiko = $egfrRounded < 45;

        $statusAman = $adaFaktorRisiko || $egfrBerisiko ? 'Berisiko' : 'Aman';

        $skrining->update([
            'kreatinin' => $scr,
            'umur' => $umur,
            'jenis_kelamin' => $jk,
            'nilai_egfr' => $egfrRounded,
            'kategori_kdigo' => $kategori,
            'status_aman' => $statusAman,
            'status_tahap' => 'hasil',
        ]);

        $pasien->update([
            'status' => 'selesai',
        ]);

        return redirect()->route('skrining.hasil', $skrining->id);
    }

    public function hasil(\App\Models\Skrining $skrining)
    {
        $pasien = $skrining->pasien;
        return view('skrining.hasil', compact('skrining', 'pasien'));
    }

    public function exportPdf(\App\Models\Skrining $skrining)
    {
        $skrining->load('pasien');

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

        $namaFile = 'hasil-skrining-' . str_replace(' ', '-', strtolower($pasien->nomor_rm)) . '.pdf';

        $pdf = Pdf::loadView('exports.hasil-skrining-pdf', compact('skrining', 'pasien', 'nilaiEgfr', 'statusAkhir', 'pertanyaan'))->setPaper('a4', 'portrait');

        return $pdf->download($namaFile);
    }

    public function rekomendasi(\App\Models\Skrining $skrining)
    {
        $pasien = $skrining->pasien;

        return view('skrining.rekomendasi', compact('skrining', 'pasien'));
    }

    public function konfirmasiEdukasi(\App\Models\Skrining $skrining)
    {
        Alert::success('Edukasi Terkonfirmasi', 'Seluruh edukasi persiapan pasien telah dikonfirmasi!');

        return redirect()->route('dashboard');
    }
}
