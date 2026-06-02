<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'sender_id',
        'receiver_id',
        'order_id',
        'body',
        'is_read'
    ];

    public function sender()
    {
        return $this->belongsTo(\App\Models\Customer::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(\App\Models\Artisan::class, 'receiver_id');
    }
}
