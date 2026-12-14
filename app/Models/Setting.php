<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    public const DEFAULT_TESTIMONY_REEL = 'https://www.instagram.com/reel/DYsPI45Ilqv/';

    /**
     * Where "Testimonies" links point: the young mothers' video testimonies on Instagram.
     */
    /**
     * WhatsApp number in international digits (e.g. 250782539657), or null when the saved
     * number cannot be a WhatsApp number. Uses the WhatsApp field, else the main phone.
     */
    public static function whatsappNumber(): ?string
    {
        try {
            $setting = static::first();
        } catch (\Throwable $e) {
            return null;
        }
        if (! $setting) {
            return null;
        }

        return static::normalizeWhatsapp($setting->whatsapp ?? null) ?? static::normalizeWhatsapp($setting->phone);
    }

    /** Rwandan numbers must be mobile numbers (07x…); other countries need a full international number. */
    public static function normalizeWhatsapp(?string $raw): ?string
    {
        $raw = trim((string) $raw);
        if ($raw === '') {
            return null;
        }
        $digits = preg_replace('/\D+/', '', $raw);
        if (str_starts_with($raw, '00')) {
            $digits = substr($digits, 2);
        } elseif (preg_match('/^0\d{9}$/', $digits)) {
            $digits = '250' . substr($digits, 1); // local Rwandan format 07xxxxxxxx
        } elseif (preg_match('/^7\d{8}$/', $digits)) {
            $digits = '250' . $digits;
        }

        if (str_starts_with($digits, '250')) {
            // MTN 078/079, Airtel 072/073 — landlines cannot use WhatsApp.
            return preg_match('/^2507[2389]\d{7}$/', $digits) ? $digits : null;
        }

        return preg_match('/^[1-9]\d{9,14}$/', $digits) ? $digits : null;
    }

    public static function testimonyUrl(): string
    {
        try {
            $url = trim((string) optional(static::first())->testimony_reel_url);
        } catch (\Throwable $e) {
            $url = '';
        }

        return $url !== '' ? $url : self::DEFAULT_TESTIMONY_REEL;
    }
}
