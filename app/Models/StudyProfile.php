<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudyProfile extends Model
{
    protected $fillable = [
        'student_name',
        'challenge',
        'learning_preference',
        'self_testing',
        'focus_duration',
        'distraction',
        'break_frequency',
        'academic_goal',
        'recommended_technique_1',
        'recommended_technique_2',
        'habits_summary',
        'strengths',
        'risks',
    ];

    public function weeklyStudyPlans(): HasMany
    {
        return $this->hasMany(WeeklyStudyPlan::class);
    }
}
