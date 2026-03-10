<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Annotation extends Model
{
    protected $fillable = [
        'user_id',
        'pdf_id', // ✅ Changed from study_id
        'page_number',
        'coordinates',
        'selected_text',
        'comment',
        'type',
        'color',
        'variable_id',
    ];

    protected $casts = [
        'coordinates' => 'array',
        'page_number' => 'integer',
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

    // ✅ User relationship
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ✅ Variable relationship
    public function variable(): BelongsTo
    {
        return $this->belongsTo(Variable::class);
    }
}