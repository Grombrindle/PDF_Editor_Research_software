<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Pdf extends Model
{
    protected $fillable = [
        'study_id',
        'title',
        'filename',
        'original_name',
        'page_count',
        'version',
        'description',
    ];

    protected $casts = [
        'page_count' => 'integer',
    ];

    // ✅ PDF URL with cache-busting
    public function getPdfUrlAttribute(): ?string
    {
        if (empty($this->filename)) {
            return null;
        }

        $timestamp = '';
        if (Storage::disk('public')->exists($this->filename)) {
            $path = Storage::disk('public')->path($this->filename);
            if (file_exists($path)) {
                $timestamp = '?v=' . filemtime($path);
            }
        }

        return route('pdfs.serve', $this) . $timestamp;
    }

    // ✅ Study relationship
    public function study(): BelongsTo
    {
        return $this->belongsTo(Study::class);
    }

    // ✅ Annotations relationship
    public function annotations(): HasMany
    {
        return $this->hasMany(Annotation::class);
    }

    // ✅ Extractions relationship
    public function extractions(): HasMany
    {
        return $this->hasMany(Extraction::class);
    }

    // ✅ Scope for latest version
    public function scopeLatestVersion($query)
    {
        return $query->orderBy('version', 'desc')->orderBy('created_at', 'desc');
    }

    // ✅ Get file size
    public function getFileSizeAttribute(): ?string
    {
        if (!Storage::disk('public')->exists($this->filename)) {
            return null;
        }

        $bytes = Storage::disk('public')->size($this->filename);
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);

        return round($bytes, 2) . ' ' . $units[$pow];
    }
}