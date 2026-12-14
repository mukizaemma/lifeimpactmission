<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * A photo in the Image Gallery: either uploaded to the gallery (folder "gallery")
 * or a photo of an Update/post shown in the gallery (news_id set, folder "news" or "galleries").
 */
class Image extends Model
{
    use HasFactory;
    use SoftDeletes;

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

    public function post()
    {
        return $this->belongsTo(News::class, 'news_id');
    }

    /** True when the photo belongs to an Update (removing it only hides it from the gallery). */
    public function isFromPost(): bool
    {
        return ! empty($this->news_id);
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
     * Position for a freshly added image: above everything else.
     */
    public static function topPosition(): int
    {
        return ((int) static::withTrashed()->min('sort_order')) - 1;
    }

    /**
     * Groups of visible images that share the same file content, keyed by hash.
     * Within a group, photos that belong to a post come first so they are the copy kept.
     */
    public static function duplicateGroups(): \Illuminate\Support\Collection
    {
        if (! static::hasOrderingColumns()) {
            return collect();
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
            ->toBase()
            ->groupBy('hash')
            ->map(function ($group) {
                // Keep a photo used by an update first, then the one highest in the gallery.
                $sorted = $group->all();
                usort($sorted, fn ($a, $b) => [$a->isFromPost() ? 0 : 1, (int) $a->sort_order, -$a->id]
                    <=> [$b->isFromPost() ? 0 : 1, (int) $b->sort_order, -$b->id]);

                return new Collection($sorted);
            });
    }

    public function folderName(): string
    {
        return $this->folder ?: 'gallery';
    }

    public function storagePath(): string
    {
        return 'images/' . $this->folderName() . '/' . ltrim((string) $this->image, '/');
    }

    public function imageUrl(): string
    {
        if (empty($this->image)) {
            return asset('assets/img/gallery/gallery-1.jpg');
        }

        return asset('storage/' . $this->storagePath());
    }

    /**
     * Remove from the gallery. Gallery uploads are deleted with their file (unless another
     * row uses the same file); post photos are only hidden, the post keeps them.
     */
    public function removeFromGallery(): void
    {
        if ($this->isFromPost()) {
            $this->delete();

            return;
        }

        $shared = static::withTrashed()
            ->whereKeyNot($this->getKey())
            ->where('image', $this->image)
            ->where(fn ($q) => $q->where('folder', $this->folderName())->orWhereNull('folder'))
            ->exists();

        if (! $shared && $this->image) {
            Storage::disk('public')->delete($this->storagePath());
        }

        $this->forceDelete();
    }
}
