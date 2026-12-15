<?php

namespace Database\Seeders;

use App\Models\Flashcard;
use App\Models\StudyNote;
use App\Models\StudyProfile;
use App\Models\WeeklyStudyPlan;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (StudyProfile::exists()) {
            return;
        }

        $profile = StudyProfile::create([
            'student_name' => "Muhammad A'thif Uzair",
            'challenge' => 'Procrastination and limited study time before exams',
            'learning_preference' => 'Hands-on examples and structured tables',
            'self_testing' => 'Mostly rereading notes',
            'focus_duration' => '30-45 minutes',
            'distraction' => 'Phone notifications and social media',
            'break_frequency' => 'Every 45-60 minutes',
            'academic_goal' => 'Score A in BICS 2306 Software Engineering',
            'recommended_technique_1' => 'Practice Testing',
            'recommended_technique_2' => 'Spaced Practice',
            'habits_summary' => 'Focus window: 30-45 minutes with breaks Every 45-60 minutes. Current comprehension check: Mostly rereading notes.',
            'strengths' => 'Clear academic goal (Score A in BICS 2306 Software Engineering) and preference for Hands-on examples and structured tables.',
            'risks' => 'Main challenge: Procrastination and limited study time before exams. Primary distraction: Phone notifications and social media.',
        ]);

        $note = StudyNote::create([
            'subject' => 'BICS 2306 Software Engineering',
            'title' => 'Requirements Engineering & Process Models',
            'content' => "Requirements Elicitation: Gathering requirements using interviews, surveys, and observation.\n"
                . "Functional vs Non-Functional Requirements: Functional describes what the system does; non-functional describes quality attributes like performance.\n"
                . "Use Case Modeling: Identifies actors, use cases, basic flow, alternate flows, and exception flows.\n"
                . "Evolutionary Prototyping: Building an initial prototype, collecting user feedback, and refining it iteratively.\n"
                . "Black-Box Testing: Equivalence partitioning and boundary value analysis verify inputs without inspecting internal code.",
        ]);

        WeeklyStudyPlan::create([
            'study_profile_id' => $profile->id,
            'study_note_id' => $note->id,
            'subject' => $note->subject,
            'hours_per_week' => 12,
            'days_until_exam' => 28,
            'plan_json' => [
                'weeks_count' => 4,
                'weeks' => [
                    ['week' => 'Week 1', 'topics' => 'Requirements Elicitation; Functional vs Non-Functional Requirements', 'technique' => 'Practice Testing', 'practice_test' => 'No', 'total_time' => '720 min'],
                    ['week' => 'Week 2', 'topics' => 'Use Case Modeling; Evolutionary Prototyping', 'technique' => 'Spaced Practice', 'practice_test' => 'Yes', 'total_time' => '720 min'],
                    ['week' => 'Week 3', 'topics' => 'Black-Box Testing; Requirements Elicitation', 'technique' => 'Practice Testing', 'practice_test' => 'Yes', 'total_time' => '720 min'],
                    ['week' => 'Week 4', 'topics' => 'Full Syllabus Spaced Review & Timed Mock', 'technique' => 'Spaced Practice', 'practice_test' => 'Yes', 'total_time' => '720 min'],
                ],
                'example_week' => [
                    ['day' => 'Monday', 'task' => 'Initial review & self-explain: Requirements Elicitation', 'technique' => 'Practice Testing', 'duration' => '40 mins'],
                    ['day' => 'Wednesday', 'task' => 'Flashcards & active recall: Functional vs Non-Functional Requirements', 'technique' => 'Practice Testing', 'duration' => '35 mins'],
                    ['day' => 'Friday', 'task' => 'Spaced review & mixed practice', 'technique' => 'Spaced Practice', 'duration' => '45 mins'],
                    ['day' => 'Sunday', 'task' => 'Weekly mini practice test & check-in', 'technique' => 'Practice Testing', 'duration' => '40 mins'],
                ],
                'risk_note' => "Tailored for Muhammad A'thif Uzair (Challenge: Procrastination and limited study time before exams). Daily blocks kept under 50 minutes.",
            ],
        ]);

        Flashcard::create([
            'study_note_id' => $note->id,
            'item_type' => 'flashcard',
            'difficulty' => 'easy',
            'question' => 'Explain: Requirements Elicitation',
            'answer' => 'Gathering requirements using interviews, surveys, and observation.',
            'source_citation' => 'Source - Requirements Engineering & Process Models',
        ]);

        Flashcard::create([
            'study_note_id' => $note->id,
            'item_type' => 'practice_question',
            'difficulty' => 'medium',
            'question' => 'What is the difference between Functional and Non-Functional Requirements?',
            'answer' => 'Functional describes what the system does; non-functional describes quality attributes like performance.',
            'source_citation' => 'Source - Requirements Engineering & Process Models',
        ]);
    }
}
