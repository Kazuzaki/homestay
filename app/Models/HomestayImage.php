<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomestayImage extends Model
{
    protected $fillable = [
        'homestay_id', 'image_url', 'is_primary'
    ];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    public $timestamps = false;

    public function homestay()
    {
        return $this->belongsTo(Homestay::class);
    }

    public function setPrimary()
    {
        self::where('homestay_id', $this->homestay_id)
            ->where('id', '!=', $this->id)
            ->update(['is_primary' => false]);
        
        $this->is_primary = true;
        $this->save();
    }
}