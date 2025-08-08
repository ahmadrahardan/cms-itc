<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dashboard extends Model
{
    use HasFactory;

    protected $fillable = [
        'tahun_id',
        'header',
    ];

    public function tahun()
    {
        return $this->belongsTo(Tahun::class);
    }
}
