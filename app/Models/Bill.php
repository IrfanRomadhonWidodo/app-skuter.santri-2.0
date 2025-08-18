<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bill extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'student_id',
        'bill_group_id',
        'total_amount',
        'status',
        'due_date',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'due_date' => 'datetime',
        ];
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function billGroup()
    {
        return $this->belongsTo(BillGroup::class);
    }

    public function installments()
    {
        return $this->hasMany(Installment::class);
    }
}
