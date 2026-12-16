<?php

namespace App\Models;

use App\Support\Helpers;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Post extends Model
{
    protected $fillable = [
        'category_id', 'user_id', 'title', 'slug', 'excerpt', 'content',
        'thumbnail', 'status', 'published_at', 'views',
    ];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /** Hanya artikel berstatus published yang tanggal terbitnya sudah lewat. */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function getThumbnailUrlAttribute(): string
    {
        return Helpers::imageUrl($this->thumbnail, 'assets/images/post/post-6.jpg');
    }

    public function getExcerptTextAttribute(): string
    {
        return $this->excerpt ?: Str::limit(strip_tags($this->content), 180);
    }

    /** Isi artikel dipecah per paragraf (pemisah: baris kosong). */
    public function getParagraphsAttribute(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R{2,}/', (string) $this->content))));
    }

    /** Hapus file gambar upload (gambar bawaan template tidak disentuh). */
    public function deleteThumbnailFile(): void
    {
        if ($this->thumbnail && ! str_starts_with($this->thumbnail, 'assets/')) {
            Storage::disk('public')->delete($this->thumbnail);
        }
    }
}
