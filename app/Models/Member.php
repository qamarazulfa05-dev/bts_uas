<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'nama',
        'posisi',
        'umur',
        'foto'
    ];

    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }
}