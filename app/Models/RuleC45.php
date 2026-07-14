<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RuleC45 extends Model
{
    protected $fillable = ['user_id', 'rule_condition', 'keputusan'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
