<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SenderWebhook extends Model
{
    protected $table = 'sender_webhooks';

    protected $fillable = [
        'sender',
        'webhook_url',
        'is_active',
        'timeout',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'timeout' => 'integer',
    ];

    // Optional: Helper untuk cari endpoint aktif berdasarkan sender
    public static function forSender(?string $sender): ?self
    {
        if (!$sender) return null;

        return self::query()
            ->where('sender', $sender)
            ->where('is_active', true)
            ->first();
    }
}
