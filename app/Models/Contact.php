<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'tahun_id',
        'person_1',
        'phone_number_1',
        'person_2',
        'phone_number_2',
    ];

    public function tahun()
    {
        return $this->belongsTo(Tahun::class);
    }
}
