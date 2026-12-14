<?php

namespace App\Support;

use App\Models\Blogimages;
use App\Models\Image;
use App\Models\News;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * Keeps the Image Gallery in step with photos uploaded to Updates (posts).
 *
 * Each post photo gets a linked row in `images` (folder = news / galleries) so it can be
 * ordered, filtered and de-duplicated like any gallery photo. Removing a linked row from
 * the gallery only hides it there (soft delete): the post keeps its photo.
 */
class GallerySync
{
    public static function enabled(): bool
    {
        static $enabled;

        try {
            return $enabled ??= Schema::hasColumn('images', 'blogimage_id');
        } catch (\Throwable $e) {
            return false;
        }
    }

    public static function syncPost(News $post): void
    {
        if (! static::enabled()) {
            return;
        }

        $linked = Image::withTrashed()->where('news_id', $post->id)->get();

        // Cover photo
        $cover = $linked->first(fn ($i) => $i->blogimage_id === null);
        if (! empty($post->image)) {
            if (! $cover) {
                static::create($post, 'news', $post->image, null, $post->created_at);
            } elseif ($cover->image !== $post->image) {
                // Cover replaced: show the new one (and un-hide it).
                $cover->image = $post->image;
                $cover->hash = static::hash('news', $post->image);
                $cover->deleted_at = null;
                $cover->sort_order = Image::topPosition();
                $cover->save();
            }
        } elseif ($cover) {
            $cover->forceDelete();
        }

        // Gallery photos of the post
        $photos = Blogimages::where('news_id', $post->id)->get();
        $photoIds = $photos->pluck('id')->all();

        foreach ($photos as $photo) {
            if (! $linked->contains(fn ($i) => (int) $i->blogimage_id === (int) $photo->id) && ! empty($photo->gallery)) {
                static::create($post, 'galleries', $photo->gallery, $photo->id, $photo->created_at);
            }
        }

        // Photos removed from the post leave the gallery too.
        $linked->filter(fn ($i) => $i->blogimage_id !== null && ! in_array((int) $i->blogimage_id, $photoIds, true))
            ->each->forceDelete();
    }

    public static function removePost(int $postId): void
    {
        if (static::enabled()) {
            Image::withTrashed()->where('news_id', $postId)->forceDelete();
        }
    }

    public static function hash(string $folder, ?string $file): ?string
    {
        if (empty($file)) {
            return null;
        }
        $path = 'images/' . $folder . '/' . ltrim($file, '/');

        return Storage::disk('public')->exists($path) ? (md5_file(Storage::disk('public')->path($path)) ?: null) : null;
    }

    private static function create(News $post, string $folder, string $file, ?int $blogimageId, $createdAt): void
    {
        $image = new Image([
            'image' => $file,
            'caption' => $post->title,
            'hash' => static::hash($folder, $file),
            'sort_order' => Image::topPosition(),
        ]);
        $image->folder = $folder;
        $image->news_id = $post->id;
        $image->blogimage_id = $blogimageId;
        $image->created_at = $createdAt ?? now();
        $image->save();
    }
}
