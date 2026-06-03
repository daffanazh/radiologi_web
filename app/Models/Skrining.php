<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skrining extends Model
{
    protected $table = 'skrining';

    protected $fillable = ['pasien_id', 'riwayat_alergi_kontras', 'reaksi_alergi_berat', 'riwayat_asma', 'riwayat_penyakit_ginjal', 'kreatinin', 'umur', 'jenis_kelamin', 'nilai_egfr', 'kategori_kdigo', 'status_aman', 'status_tahap'];

    protected $casts = [
        'riwayat_alergi_kontras' => 'boolean',
        'reaksi_alergi_berat' => 'boolean',
        'riwayat_asma' => 'boolean',
        'riwayat_penyakit_ginjal' => 'boolean',
        'kreatinin' => 'decimal:2',
        'nilai_egfr' => 'integer',
        'umur' => 'integer',
    ];

    public function pasien()
    {
        return $this->belongsTo(Pasien::class);
    }
}
