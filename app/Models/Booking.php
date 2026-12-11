<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class Booking extends Model
{
    protected $fillable = [
        'booking_code', 'user_id', 'room_id', 'check_in', 'check_out',
        'guests', 'total_price', 'deposit_amount', 'payment_method','payment_type',
        'payment_status', 'booking_status', 'qr_code', 'notes'
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'total_price' => 'decimal:2',
        'deposit_amount' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($booking) {
            $booking->booking_code = 'BK' . strtoupper(Str::random(8));
        });

        static::created(function ($booking) {
            try {
                $booking->generateQRCode();
            } catch (\Exception $e) {
                \Log::error('QR Code generation failed: ' . $e->getMessage());
            }
        });
    }

   public function generateQRCode()
{
    try {
        $qrData = json_encode([
            'booking_code' => $this->booking_code,
            'id' => $this->id,
            'check_in' => $this->check_in->format('Y-m-d'),
            'check_out' => $this->check_out->format('Y-m-d')
        ]);

        \Log::info('🔍 QR Data length: ' . strlen($qrData) . ' bytes');

        $options = new QROptions([
            'version'      => 5,             
            'outputType'   => QRCode::OUTPUT_IMAGE_PNG,
            'eccLevel'     => QRCode::ECC_L, 
            'scale'        => 8,            
            'imageBase64'  => true,           
        ]);

        $qrcode = new QRCode($options);
        $qrImage = $qrcode->render($qrData); 

        $fileName = 'qr_' . $this->booking_code . '.png';
        $path = 'qrcodes/' . $fileName;
        
        if (!Storage::disk('public')->exists('qrcodes')) {
            Storage::disk('public')->makeDirectory('qrcodes');
        }
        
        if (strpos($qrImage, 'data:image') === 0) {
            $imageData = explode(',', $qrImage)[1];
            Storage::disk('public')->put($path, base64_decode($imageData));
        }
        
        $this->qr_code = $path;
        $this->saveQuietly();

        \Log::info('✅ QR Code generated successfully', [
            'booking_id' => $this->id,
            'booking_code' => $this->booking_code,
            'path' => $path
        ]);

        return true;

    } catch (\Exception $e) {
        \Log::error('❌ QR Code generation error: ' . $e->getMessage());
        \Log::error($e->getTraceAsString());
        
        return false;
    }
}

    // Relationships
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function room()
    {
        return $this->belongsTo(\App\Models\Room::class);
    }

    public function payment()
    {
        return $this->hasOne(\App\Models\Payment::class);
    }

    public function payments()
    {
        return $this->hasMany(\App\Models\Payment::class);
    }

    public function review()
    {
        return $this->hasOne(\App\Models\Review::class);
    }

    public function getRemainingAmount()
    {
        return $this->total_price - $this->deposit_amount;
    }

    public function getTotalNights()
    {
        return $this->check_in->diffInDays($this->check_out);
    }

    public function getQRCodeUrl()
    {
        if ($this->qr_code) {
            return asset('storage/' . $this->qr_code);
        }
        return null;
    }
      public function getPaymentTypeLabel()
{
    return match($this->payment_type) {
        '50_percent' => 'Đặt cọc 50%',
        '100_percent' => 'Thanh toán 100%',
        default => 'Không xác định',
    };
}

public function getAmountToPay()
{
    if ($this->payment_status == 'deposit_paid' && $this->payment_type == '50_percent') {
        return $this->getRemainingAmount();
    }
    
    if ($this->payment_type == '50_percent') {
        return $this->deposit_amount;
    }
    
    return $this->total_price;
}
}