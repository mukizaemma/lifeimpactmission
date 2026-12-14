<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

/**
 * Editable website texts and images ("Texts & Images" in the admin).
 * The list of fields, their labels and default values live in config/site_content.php.
 */
class SiteContent extends Model
{
    protected $fillable = ['key', 'value'];

    private static ?array $values = null;

    private static ?array $fields = null;

    /** Saved values, loaded once per request. */
    public static function values(): array
    {
        if (static::$values === null) {
            try {
                static::$values = Schema::hasTable('site_contents')
                    ? static::query()->pluck('value', 'key')->all()
                    : [];
            } catch (\Throwable $e) {
                static::$values = [];
            }
        }

        return static::$values;
    }

    public static function flush(): void
    {
        static::$values = null;
    }

    /** Every field definition keyed by its full key. */
    public static function fields(): array
    {
        if (static::$fields === null) {
            static::$fields = [];
            foreach (config('site_content.groups', []) as $groupKey => $group) {
                foreach ($group['fields'] ?? [] as $key => $field) {
                    static::$fields[$key] = $field + ['group' => $groupKey, 'type' => 'text', 'default' => ''];
                }
            }
        }

        return static::$fields;
    }

    public static function text(string $key, ?string $fallback = null): string
    {
        $value = static::values()[$key] ?? null;
        if ($value !== null && trim($value) !== '') {
            return $value;
        }

        return (string) ($fallback ?? (static::fields()[$key]['default'] ?? ''));
    }

    public static function imageUrl(string $key, ?string $fallback = null): ?string
    {
        $value = static::values()[$key] ?? null;
        if ($value !== null && trim($value) !== '') {
            return ilm_image_url('images/content', $value);
        }

        return $fallback;
    }
}
