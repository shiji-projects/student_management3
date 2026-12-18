<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffDetail extends Model
{
    protected $fillable = [
        'user_id',
        'staff_number',
        'phone',
        'address',
        'gender',
        'date_of_birth',
        'designation',
        'joining_date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}