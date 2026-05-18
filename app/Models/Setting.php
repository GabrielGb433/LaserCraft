<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'settings';

    protected $fillable = [
        'whatsapp',
        'instagram',
        'facebook',
        'email',
        'address',
        'phone',
        'institutional_text',
        'hero_title',
        'hero_subtitle',
        'site_title',
        'site_description',
        'logo',
        'favicon',
        'currency',
        'timezone',
    ];

    public $timestamps = true;

    /**
     * Get a setting value, with fallback to default
     */
    public static function get($key, $default = null)
    {
        $setting = static::first();

        if (!$setting) {
            return $default;
        }

        return $setting->$key ?? $default;
    }


    /**
     * Get WhatsApp link with message
     */
    public function getWhatsAppLinkAttribute(): ?string
    {
        if (!$this->whatsapp) {
            return null;
        }

        // Remove non-numeric characters
        $phone = preg_replace('/\D/', '', $this->whatsapp);

        // Add country code if not present
        if (strlen($phone) === 11) {
            $phone = "55{$phone}";
        }

        return "https://wa.me/{$phone}";
    }

    /**
     * Get Instagram profile link
     */
    public function getInstagramLinkAttribute(): ?string
    {
        if (!$this->instagram) {
            return null;
        }

        $username = str_replace('@', '', $this->instagram);
        return "https://instagram.com/{$username}";
    }

    /**
     * Get Facebook profile link
     */
    public function getFacebookLinkAttribute(): ?string
    {
        if (!$this->facebook) {
            return null;
        }

        return "https://facebook.com/{$this->facebook}";
    }
}
