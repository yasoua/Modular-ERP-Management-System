<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    use HasFactory;

    protected $guarded=['id'];

    public function schooltype()
    {
        return $this->belongsTo(School_Type::class, 'school_type_id');
    }

    public function cadre()
    {
        return $this->belongsTo(Cadre::class, 'cadre_id');
    }

    public function employee()
    {
        return $this->hasMany(Employee::class);
    }

    public function user()
    {
        return $this->hasMany(User::class, 'school_id');
    }

}
