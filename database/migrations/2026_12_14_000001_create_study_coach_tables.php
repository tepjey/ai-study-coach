<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('student_name');
            $table->string('challenge');
            $table->string('learning_preference');
            $table->string('self_testing');
            $table->string('focus_duration');
            $table->string('distraction');
            $table->string('break_frequency');
            $table->string('academic_goal');
            $table->string('recommended_technique_1');
            $table->string('recommended_technique_2');
            $table->text('habits_summary');
            $table->text('strengths');
            $table->text('risks');
            $table->timestamps();
        });

        Schema::create('study_notes', function (Blueprint $table) {
            $table->id();
            $table->string('subject');
            $table->string('title');
            $table->longText('content');
            $table->timestamps();
        });

        Schema::create('weekly_study_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_profile_id')->nullable()->constrained('study_profiles')->nullOnDelete();
            $table->foreignId('study_note_id')->constrained('study_notes')->cascadeOnDelete();
            $table->string('subject');
            $table->integer('hours_per_week');
            $table->integer('days_until_exam');
            $table->json('plan_json');
            $table->text('practice_feedback')->nullable();
            $table->json('adjusted_days_json')->nullable();
            $table->timestamps();
        });

        Schema::create('flashcards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_note_id')->constrained('study_notes')->cascadeOnDelete();
            $table->enum('item_type', ['flashcard', 'practice_question'])->default('flashcard');
            $table->enum('difficulty', ['easy', 'medium', 'hard'])->default('medium');
            $table->text('question');
            $table->text('answer');
            $table->string('source_citation');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flashcards');
        Schema::dropIfExists('weekly_study_plans');
        Schema::dropIfExists('study_notes');
        Schema::dropIfExists('study_profiles');
    }
};
