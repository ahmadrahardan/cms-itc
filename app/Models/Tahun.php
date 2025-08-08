<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tahun extends Model
{
    use HasFactory;

    protected $fillable = [
        'tahun',
        'order',
        'logo',
        'background',
        'timeline',
    ];

    public function dashboard()
    {
        return $this->hasOne(Dashboard::class);
    }

    public function banner()
    {
        return $this->hasOne(Banner::class);
    }

    public function faq()
    {
        return $this->hasMany(Faq::class);
    }

    public function contact()
    {
        return $this->hasOne(Contact::class);
    }

    public function sponsor()
    {
        return $this->hasMany(Sponsor::class);
    }

    public function auth()
    {
        return $this->hasMany(Auth::class);
    }

    public function bidangLomba()
    {
        return $this->hasMany(BidangLomba::class);
    }
}
