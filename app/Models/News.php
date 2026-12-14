<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class News extends Model
{
    use HasFactory;

    protected $table = 'news';

    protected $fillable = [
        'title',
        'author',
        'body',
        'slug',
        'image',
        'is_featured',
        'featured_label',
        'event_date',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'event_date' => 'date',
    ];

    public function Blogimages()
    {
        return $this->hasMany(Blogimages::class);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    /**
     * The single post highlighted across the site as the "Recent Achievement".
     * Falls back to the newest post when nothing has been marked as featured.
     */
    public static function spotlight(): ?self
    {
        try {
            if (Schema::hasColumn('news', 'is_featured')) {
                $featured = static::featured()->latest('updated_at')->first();
                if ($featured) {
                    return $featured;
                }
            }

            return static::latest()->first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Make this the only featured post.
     */
    public function makeOnlyFeatured(): void
    {
        static::where('is_featured', true)
            ->when($this->exists, fn ($q) => $q->whereKeyNot($this->getKey()))
            ->update(['is_featured' => false]);
        $this->is_featured = true;
    }

    public function label(): string
    {
        return $this->featured_label ?: 'Recent Achievement';
    }

    public function displayDate(): ?\Illuminate\Support\Carbon
    {
        return $this->event_date ?? $this->created_at;
    }

    public function imageUrl(): string
    {
        return ilm_image_url('images/news', $this->image);
    }

    /**
     * Body rendered as HTML. Posts written in the admin editor already contain
     * HTML; plain-text posts are converted to paragraphs.
     */
    public function bodyHtml(): string
    {
        $body = (string) $this->body;

        if ($body === strip_tags($body)) {
            $paragraphs = preg_split("/\R{2,}/", trim($body)) ?: [];

            return collect($paragraphs)
                ->map(fn ($p) => '<p>' . nl2br(e(trim($p))) . '</p>')
                ->implode("\n");
        }

        // Strip anything executable from editor HTML.
        $body = preg_replace('#<(script|style|iframe|object|embed)\b[^>]*>.*?</\1>#is', '', $body);
        $body = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $body);
        $body = preg_replace('/(href|src)\s*=\s*(["\'])\s*javascript:[^"\']*\2/i', '$1="#"', $body);

        return $body;
    }

    public function excerpt(int $limit = 160): string
    {
        $text = html_entity_decode(strip_tags(str_replace(['</p>', '<br>', '<br/>', '<br />'], ' ', (string) $this->body)));

        return Str::limit(trim(preg_replace('/\s+/', ' ', $text)), $limit, '…');
    }
}
