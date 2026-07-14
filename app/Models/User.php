<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'username', 'email', 'password', 'role', 'photo'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function kelas()
    {
        return $this->hasMany(Kelas::class);
    }

    public function mataPelajarans()
    {
        return $this->hasMany(MataPelajaran::class);
    }

    public function parameterKriterias()
    {
        return $this->hasMany(ParameterKriteria::class);
    }

    public function dataLatihs()
    {
        return $this->hasMany(DataLatih::class);
    }

    public function ruleC45s()
    {
        return $this->hasMany(RuleC45::class);
    }

    public function siswas()
    {
        return $this->hasMany(Siswa::class);
    }

    public function evaluasiPrestasis()
    {
        return $this->hasMany(EvaluasiPrestasi::class);
    }
}
