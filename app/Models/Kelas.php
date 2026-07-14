<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $fillable = ['user_id', 'nama_kelas', 'tahun_ajaran', 'tingkat_kelas'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function guru()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function siswas()
    {
        return $this->hasMany(Siswa::class);
    }
}
