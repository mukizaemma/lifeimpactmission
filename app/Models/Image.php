<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Image extends Model
{
    use HasFactory;

    protected $table = 'images';

    protected $fillable = [
        'program_id',
        'caption',
        'image',
        'sort_order',
        'hash',
    ];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    /**
     * Manual order (drag & drop in admin); new uploads go to the top.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        if (static::hasOrderingColumns()) {
            $query->orderBy('sort_order');
        }

        return $query->orderByDesc('created_at')->orderByDesc('id');
    }

    public static function hasOrderingColumns(): bool
    {
        static $has;

        try {
            return $has ??= Schema::hasColumn('images', 'sort_order');
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Position for a freshly uploaded image: above everything else.
     */
    public static function topPosition(): int
    {
        return ((int) static::min('sort_order')) - 1;
    }

    /**
     * Groups of images that share the same file content, keyed by hash.
     */
    public static function duplicateGroups(): Collection
    {
        if (! static::hasOrderingColumns()) {
            return new Collection();
        }

        $hashes = static::query()
            ->whereNotNull('hash')
            ->groupBy('hash')
            ->havingRaw('COUNT(*) > 1')
            ->pluck('hash');

        return static::query()
            ->whereIn('hash', $hashes)
            ->ordered()
            ->get()
            ->groupBy('hash');
    }

    public function imageUrl(): string
    {
        if (empty($this->image)) {
            return asset('assets/img/gallery/gallery-1.jpg');
        }

        return asset('storage/images/gallery/' . ltrim($this->image, '/'));
    }
}
