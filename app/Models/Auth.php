<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Auth extends Model
{
    use HasFactory;

    protected $fillable = [
        'tahun_id',
        'login',
        'register'
    ];

    public function tahun()
    {
        return $this->belongsTo(Tahun::class);
    }
}
