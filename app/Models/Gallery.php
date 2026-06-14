<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = [
        'member_id',
        'judul',
        'deskripsi',
        'gambar'
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}