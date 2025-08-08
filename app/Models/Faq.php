<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasFactory;

    protected $fillable = [
        'tahun_id',
        'pertanyaan',
        'jawaban',
    ];

    public function tahun()
    {
        return $this->belongsTo(Tahun::class);
    }
}
