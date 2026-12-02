<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cadre extends Model
{
    use HasFactory;

    public function school()
    {
        return $this->hasMany(School::class, 'cadre_id');
    }


}
