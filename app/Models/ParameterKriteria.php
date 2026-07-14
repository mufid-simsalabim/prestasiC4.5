<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParameterKriteria extends Model
{
    protected $fillable = ['user_id', 'nama_kriteria', 'batas_bawah', 'batas_atas', 'label_nilai', 'label_kehadiran', 'label_keaktifan', 'label_sikap'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
