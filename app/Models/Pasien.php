<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Pasien extends Model
{
    protected $table = 'pasien';

    protected $fillable = [
        'nama_lengkap',
        'nomor_rm',
        'tanggal_lahir',
        'jenis_kelamin',
        'berat_badan',
        'tinggi_badan',
        'ct_scan',
        'mri',
        'radiologi_konvensional',
        'status',
    ];

    public function skrining()
    {
        return $this->hasMany(\App\Models\Skrining::class, 'pasien_id');
    }

    public function skriningTerakhir()
    {
        return $this->hasOne(\App\Models\Skrining::class, 'pasien_id')->latestOfMany();
    }

    public function getUsiaAttribute()
    {
        return Carbon::parse($this->tanggal_lahir)->age . ' th';
    }

    public function getJkSingkatAttribute()
    {
        return $this->jenis_kelamin === 'Laki-laki' ? 'L' : 'P';
    }
}
