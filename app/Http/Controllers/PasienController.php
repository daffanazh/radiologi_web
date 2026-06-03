<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class PasienController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pasiens = Pasien::with('skriningTerakhir')->orderBy('created_at', 'desc')->get();

        $totalPasien = $pasiens->count();

        return view('pasien.index', compact('pasiens', 'totalPasien'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pasien.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nomor_rm' => ['required', 'string', 'unique:pasien,nomor_rm'],
            'tanggal_lahir' => ['required', 'date'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'berat_badan' => ['required', 'numeric', 'min:1'],
            'tinggi_badan' => ['required', 'numeric', 'min:1'],
            'ct_scan' => ['required', 'string', 'max:255'],
            'mri' => ['required', 'string', 'max:255'],
            'radiologi_konvensional' => ['required', 'string', 'max:255'],
        ]);

        $pasien = Pasien::create([
            'nama_lengkap' => $request->nama_lengkap,
            'nomor_rm' => $request->nomor_rm,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'berat_badan' => $request->berat_badan,
            'tinggi_badan' => $request->tinggi_badan,
            'ct_scan' => $request->ct_scan,
            'mri' => $request->mri,
            'radiologi_konvensional' => $request->radiologi_konvensional,
            'status' => 'menunggu',
        ]);

        Alert::success('Berhasil!', 'Data identitas pasien berhasil dimasukkan ke antrean.');

        return redirect()->route('skrining.create', $pasien->id);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pasien $pasien)
    {
        return view('pasien.edit', compact('pasien'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pasien $pasien)
    {
        $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nomor_rm' => ['required', 'string', 'max:100', 'unique:pasien,nomor_rm,' . $pasien->id],
            'tanggal_lahir' => ['required', 'date'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'berat_badan' => ['required', 'numeric', 'min:1'],
            'tinggi_badan' => ['required', 'numeric', 'min:1'],
        ]);

        $pasien->update([
            'nama_lengkap' => $request->nama_lengkap,
            'nomor_rm' => $request->nomor_rm,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'berat_badan' => $request->berat_badan,
            'tinggi_badan' => $request->tinggi_badan,
        ]);

        Alert::success('Berhasil!', 'Data pasien berhasil diperbarui.');

        return redirect()->route('skrining.create', $pasien->id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
