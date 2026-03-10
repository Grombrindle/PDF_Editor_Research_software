<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Study extends Model
{
    protected $fillable = [
        'project_id',
        'title',
        'status',
    ];

    // ✅ Project relationship
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    // ✅ PDFs relationship (NEW)
    public function pdfs(): HasMany
    {
        return $this->hasMany(Pdf::class);
    }

    // ✅ Latest PDF (convenience method)
    public function getLatestPdfAttribute()
    {
        return $this->pdfs()->latestVersion()->first();
    }

    // ✅ Annotations through PDFs
    public function annotations()
    {
        return $this->hasManyThrough(Annotation::class, Pdf::class);
    }

    // ✅ Extractions through PDFs
    public function extractions()
    {
        return $this->hasManyThrough(Extraction::class, Pdf::class);
    }
}