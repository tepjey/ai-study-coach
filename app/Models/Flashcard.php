<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Flashcard extends Model
{
    protected $fillable = [
        'study_note_id',
        'item_type',
        'difficulty',
        'question',
        'answer',
        'source_citation',
    ];

    public function studyNote(): BelongsTo
    {
        return $this->belongsTo(StudyNote::class);
    }
}
