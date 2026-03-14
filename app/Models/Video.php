<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Video extends Model
{
    protected $fillable = [
        'folder_id',
        'title',
        'source_type',
        'file_path',
        'embed_url',
        'description',
    ];

    public function folder(): BelongsTo
    {
        return $this->belongsTo(Folder::class);
    }

    public function getPlayUrlAttribute(): ?string
    {
        if ($this->source_type === 'upload' && $this->file_path) {
            return Storage::disk('public')->url($this->file_path);
        }
        if (in_array($this->source_type, ['youtube', 'url']) && $this->embed_url) {
            return $this->embed_url;
        }
        return null;
    }

    /** YouTube thumbnail URL, or null for non-YouTube / uploads. */
    public function getThumbnailUrlAttribute(): ?string
    {
        if ($this->source_type !== 'youtube' || ! $this->embed_url) {
            return null;
        }
        $id = $this->youtube_video_id;
        if (! $id) {
            return null;
        }
        return "https://img.youtube.com/vi/{$id}/hqdefault.jpg";
    }

    /** Extract YouTube video ID from embed_url. */
    public function getYoutubeVideoIdAttribute(): ?string
    {
        if (! $this->embed_url) {
            return null;
        }
        if (preg_match('/(?:youtube\.com\/embed\/|youtu\.be\/|youtube\.com\/watch\?v=)([a-zA-Z0-9_-]+)/', $this->embed_url, $m)) {
            return $m[1];
        }
        return null;
    }

    public function isEmbed(): bool
    {
        return in_array($this->source_type, ['youtube', 'url']);
    }
}
