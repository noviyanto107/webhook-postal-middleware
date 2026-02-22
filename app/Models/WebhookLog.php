<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebhookLog extends Model
{
    protected $fillable = [
        'id_message',
        'token',
        'direction',
        'message_id',
        'to',
        'from',
        'subject',
        'timestamp_message',
        'spam_status',
        'tag',
        'status',
        'details',
        'output',
        'sent_with_ssl',
        'timestamp_status',
        'time',
        'payload',
    ];

    protected $casts = [
        'payload' => 'json',
        'sent_with_ssl' => 'boolean',
    ];
}
