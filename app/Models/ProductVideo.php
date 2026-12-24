<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVideo extends Model
{
    protected $fillable = ['product_id', 'youtube_url', 'youtube_id', 'title', 'sort_order'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Extract a YouTube video ID from common URL formats (watch, youtu.be,
     * shorts, embed, live) or from a raw 11-character video ID.
     */
    public static function parseYoutubeId(?string $url): ?string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return null;
        }

        if (preg_match('/^[A-Za-z0-9_-]{11}$/', $url)) {
            return $url;
        }

        $parts = parse_url($url);
        $host = strtolower((string) ($parts['host'] ?? ''));
        $host = preg_replace('/^(www\.|m\.|music\.)/', '', $host);

        if ($host === 'youtu.be') {
            $path = trim((string) ($parts['path'] ?? ''), '/');
            $id = explode('/', $path)[0] ?? '';
        } elseif (in_array($host, ['youtube.com', 'youtube-nocookie.com'], true)) {
            parse_str((string) ($parts['query'] ?? ''), $query);
            if (! empty($query['v'])) {
                $id = (string) $query['v'];
            } elseif (preg_match('#^/(shorts|embed|live|v)/([^/?]+)#', (string) ($parts['path'] ?? ''), $m)) {
                $id = $m[2];
            } else {
                $id = '';
            }
        } else {
            // Fallback: look for a v= or short URL pattern anywhere in the string.
            if (preg_match('~(?:youtu\.be/|[?&]v=)([A-Za-z0-9_-]{11})~', $url, $m)) {
                return $m[1];
            }

            return null;
        }

        return preg_match('/^[A-Za-z0-9_-]{11}$/', $id) ? $id : null;
    }

    public function getEmbedUrlAttribute(): string
    {
        $id = $this->youtube_id ?: static::parseYoutubeId($this->youtube_url);

        return $id ? 'https://www.youtube-nocookie.com/embed/'.$id.'?rel=0' : '';
    }

    public function getWatchUrlAttribute(): string
    {
        $id = $this->youtube_id ?: static::parseYoutubeId($this->youtube_url);

        return $id ? 'https://www.youtube.com/watch?v='.$id : (string) $this->youtube_url;
    }

    public function getThumbnailUrlAttribute(): string
    {
        $id = $this->youtube_id ?: static::parseYoutubeId($this->youtube_url);

        return $id ? 'https://i.ytimg.com/vi/'.$id.'/hqdefault.jpg' : '';
    }
}
