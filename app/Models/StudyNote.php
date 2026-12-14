<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudyNote extends Model
{
    protected $fillable = [
        'subject',
        'title',
        'content',
    ];

    public function weeklyStudyPlans(): HasMany
    {
        return $this->hasMany(WeeklyStudyPlan::class);
    }

    public function flashcards(): HasMany
    {
        return $this->hasMany(Flashcard::class);
    }
}
