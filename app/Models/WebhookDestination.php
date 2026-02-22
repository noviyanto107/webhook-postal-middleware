<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebhookDestination extends Model
{
    protected $table = 'webhook_destination';

    protected $fillable = [
        'sender_email',
        'target_url',
        'secret_key',
        'is_active',
    ];
}
