<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'phone',
        'whatsapp',
        'address',
        'description',
    ];

    /**
     * Retrieve the singleton contact settings instance.
     */
    public static function getSettings(): self
    {
        return static::firstOrCreate([], [
            'email' => 'info@sewaapart.com',
            'phone' => '(021) 1234-5678',
            'whatsapp' => '081234567890',
            'address' => 'Jakarta, Indonesia',
            'description' => 'Platform sewa apartemen terpercaya di Indonesia. Temukan hunian impian Anda.',
        ]);
    }
}
