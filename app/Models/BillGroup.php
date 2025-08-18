<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BillGroup extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'academic_year',
        'semester',
        'description',
    ];

    public function bills()
    {
        return $this->hasMany(Bill::class);
    }
}
