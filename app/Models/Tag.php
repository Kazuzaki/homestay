<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $fillable = [
        'name', 'icon'
    ];

    public $timestamps = false;

    public function homestays()
    {
        return $this->belongsToMany(Homestay::class, 'homestay_tags');
    }
}
    