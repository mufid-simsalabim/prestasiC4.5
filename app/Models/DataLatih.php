<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataLatih extends Model
{
    protected $fillable = ['user_id', 'nama', 'kelas', 'nilai_ujian', 'kehadiran', 'keaktifan', 'sikap', 'keputusan_akhir'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
