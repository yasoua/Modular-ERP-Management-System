<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $guarded=['id'];

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function careertitle()
    {
        return $this->hasOne(Career_title::class);
    }
    public function spichalist()
    {
        return $this->hasOne(Specialist::class);
    }
}
