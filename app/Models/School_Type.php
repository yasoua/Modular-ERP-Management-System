<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class School_Type extends Model
{
    use HasFactory;

    public function school()
    {
        return $this->hasMany(School::class);
    }



}
