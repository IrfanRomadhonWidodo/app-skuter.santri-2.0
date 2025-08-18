<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Installment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'bill_id',
        'due_date',
        'amount_due',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'datetime',
            'amount_due' => 'decimal:2',
        ];
    }

    public function bill()
    {
        return $this->belongsTo(Bill::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
