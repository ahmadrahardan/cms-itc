<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'tahun_id',
        'video',
        'logo',
        'description'
    ];

    public function tahun()
    {
        return $this->belongsTo(Tahun::class);
    }
}
