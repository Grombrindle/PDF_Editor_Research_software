<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Extraction extends Model
{
    protected $fillable = [
        'user_id',
        'pdf_id', // ✅ Changed from study_id
        'variable_id',
        'annotation_id',
        'extracted_value',
        'is_consensus',
    ];

    protected $casts = [
        'is_consensus' => 'boolean',
    ];

    // ✅ PDF relationship (NEW)
    public function pdf(): BelongsTo
    {
        return $this->belongsTo(Pdf::class);
    }

    // ✅ Study through PDF
    public function study()
    {
        return $this->belongsToThrough(Study::class, Pdf::class);
    }

    // ✅ Variable relationship
    public function variable(): BelongsTo
    {
        return $this->belongsTo(Variable::class);
    }

    // ✅ Annotation relationship
    public function annotation(): BelongsTo
    {
        return $this->belongsTo(Annotation::class);
    }
}