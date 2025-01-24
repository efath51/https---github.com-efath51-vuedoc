<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consumer extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'full_name',
        'address',
        'phone_number',
        // ... other consumer-specific fields ...
    ];

    /**
     * Get the user that owns the consumer.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}