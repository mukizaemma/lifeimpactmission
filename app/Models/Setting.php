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
