<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailNilaiMapel extends Model
{
    protected $fillable = ['evaluasi_id', 'mapel_id', 'nilai_angka'];

    public function evaluasi()
    {
        return $this->belongsTo(EvaluasiPrestasi::class, 'evaluasi_id');
    }

    public function mapel()
    {
        return $this->belongsTo(MataPelajaran::class, 'mapel_id');
    }
}
