<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WeeklyStudyPlan extends Model
{
    protected $fillable = [
        'study_profile_id',
        'study_note_id',
        'subject',
        'hours_per_week',
        'days_until_exam',
        'plan_json',
        'practice_feedback',
        'adjusted_days_json',
    ];

    protected $casts = [
        'plan_json' => 'array',
        'adjusted_days_json' => 'array',
    ];

    public function studyProfile(): BelongsTo
    {
        return $this->belongsTo(StudyProfile::class);
    }

    public function studyNote(): BelongsTo
    {
        return $this->belongsTo(StudyNote::class);
    }
}
