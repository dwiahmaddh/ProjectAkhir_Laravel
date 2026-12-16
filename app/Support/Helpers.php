<?php

namespace App\Support;

use App\Models\Post;
use Illuminate\Support\Str;

class Helpers
{
    /** URL gambar: aset bawaan template (assets/...) atau file upload di storage. */
    public static function imageUrl(?string $path, string $fallback): string
    {
        if (! $path) {
            return asset($fallback);
        }

        return str_starts_with($path, 'assets/') ? asset($path) : asset('storage/'.$path);
    }

    /** Slug unik untuk model apa pun yang punya kolom slug. */
    public static function uniqueSlug(string $model, string $text, ?int $ignoreId = null): string
    {
        $base = Str::slug($text) ?: 'item';
        $slug = $base;
        $i = 2;

        while ($model::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
