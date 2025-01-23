<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    protected $fillable = [
        'consumer_id',
        'service_provider_id',
        'sender_id',
        'receiver_id',
        'message',
    ];
}
