<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceProvider extends Model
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
        'service_type',
        'service_description',
        'service_location',
        'phone_number',
        'starting_price',
        'per_hour_charge',
        'is_per_hour',
    ];

    /**
     * Get the user that owns the service provider.
     */
    //    public function user():BelongsTo
//    {
//        return $this->belongsTo(User::class);
//    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

}
