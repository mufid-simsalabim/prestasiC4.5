<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvaluasiPrestasi extends Model
{
    protected $fillable = ['siswa_id', 'user_id', 'rule_id', 'parameter_id', 'nilai_rata_ujian', 'kategori_nilai', 'kategori_kehadiran', 'kategori_keaktifan', 'kategori_sikap', 'keputusan_akhir', 'tanggal_evaluasi'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function rule()
    {
        return $this->belongsTo(RuleC45::class);
    }

    public function parameter()
    {
        return $this->belongsTo(ParameterKriteria::class);
    }

    public function detailNilaiMapels()
    {
        return $this->hasMany(DetailNilaiMapel::class, 'evaluasi_id');
    }
}
