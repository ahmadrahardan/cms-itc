<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sponsor extends Model
{
    use HasFactory;

    protected $fillable = [
        'tahun_id',
        'image',
    ];

    public function tahun()
    {
        return $this->belongsTo(Tahun::class);
    }
}
