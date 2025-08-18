<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Receipt extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'payment_id',
        'receipt_number',
        'issued_date',
        'amount',
        'file_url',
    ];

    protected function casts(): array
    {
        return [
            'issued_date' => 'datetime',
            'amount' => 'decimal:2',
        ];
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($receipt) {
            if (empty($receipt->receipt_number)) {
                // Contoh format: RCPT-YYYYMMDD-UNIK
                $receipt->receipt_number = 'RCPT-' . date('Ymd') . '-' . uniqid();
            }
        });
    }
}
