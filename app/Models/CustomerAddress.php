<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerAddress extends Model
{
    protected $fillable = [
        'label', 'recipient_name', 'phone', 'address',
        'department', 'province', 'district', 'reference',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
