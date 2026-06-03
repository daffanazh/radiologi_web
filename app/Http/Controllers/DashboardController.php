<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\Skrining;

class DashboardController extends Controller
{
    public function index()
    {
        $pasiens = Pasien::query()->orderBy('created_at', 'desc')->get();

        $totalPasien = $pasiens->count();

        $totalSelesai = Pasien::query()->where('status', '=', 'selesai')->count();

        $totalMenunggu = Pasien::query()->where('status', '=', 'menunggu')->count();

        $totalResiko = Skrining::query()->where('status_aman', '=', 'Berisiko')->count();

        return view('dashboard', compact('pasiens', 'totalPasien', 'totalSelesai', 'totalMenunggu', 'totalResiko'));
    }
}
