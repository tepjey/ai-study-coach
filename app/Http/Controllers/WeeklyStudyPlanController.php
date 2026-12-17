<?php

namespace App\Http\Controllers;

use App\Models\StudyNote;
use App\Models\StudyProfile;
use App\Models\WeeklyStudyPlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WeeklyStudyPlanController extends Controller
{
    private const EVIDENCE_TECHNIQUES = [
        'Practice Testing',
        'Spaced Practice',
        'Elaborative Questioning',
        'Self-Explanation',
        'Interleaving',
    ];

    public function index(): View
    {
        $plans = WeeklyStudyPlan::with(['studyNote', 'studyProfile'])->latest()->get();

        return view('plans.index', compact('plans'));
    }

    public function create(): View
    {
        $profiles = StudyProfile::orderBy('student_name')->get();
        $notes = StudyNote::orderBy('subject')->get();

        return view('plans.create', compact('profiles', 'notes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'study_profile_id' => ['nullable', 'exists:study_profiles,id'],
                'study_note_id' => ['required', 'exists:study_notes,id'],
                'hours_per_week' => ['required', 'integer', 'min:1', 'max:80'],
                'days_until_exam' => ['required', 'integer', 'min:1', 'max:365'],
            ],
            [
                'study_note_id.required' => 'Please provide or select study notes first.',
                'hours_per_week.min' => 'Hours per week and days until exam must be positive numbers.',
                'days_until_exam.min' => 'Hours per week and days until exam must be positive numbers.',
            ]
        );

        $note = StudyNote::findOrFail($validated['study_note_id']);
        $profile = !empty($validated['study_profile_id'])
            ? StudyProfile::find($validated['study_profile_id'])
            : null;

        $planJson = $this->generatePlanData(
            $note,
            $profile,
            (int) $validated['hours_per_week'],
            (int) $validated['days_until_exam']
        );

        $plan = WeeklyStudyPlan::create([
            'study_profile_id' => $profile?->id,
            'study_note_id' => $note->id,
            'subject' => $note->subject,
            'hours_per_week' => (int) $validated['hours_per_week'],
            'days_until_exam' => (int) $validated['days_until_exam'],
            'plan_json' => $planJson,
        ]);

        return redirect()
            ->route('plans.show', $plan)
            ->with('success', 'Weekly Study Plan generated and saved to MySQL.');
    }

    public function show(WeeklyStudyPlan $plan): View
    {
        $plan->load(['studyNote', 'studyProfile']);

        return view('plans.show', compact('plan'));
    }

    public function edit(WeeklyStudyPlan $plan): View
    {
        $profiles = StudyProfile::orderBy('student_name')->get();
        $notes = StudyNote::orderBy('subject')->get();

        return view('plans.edit', compact('plan', 'profiles', 'notes'));
    }

    public function update(Request $request, WeeklyStudyPlan $plan): RedirectResponse
    {
        $validated = $request->validate(
            [
                'study_profile_id' => ['nullable', 'exists:study_profiles,id'],
                'study_note_id' => ['required', 'exists:study_notes,id'],
                'hours_per_week' => ['required', 'integer', 'min:1', 'max:80'],
                'days_until_exam' => ['required', 'integer', 'min:1', 'max:365'],
            ],
            [
                'study_note_id.required' => 'Please provide or select study notes first.',
                'hours_per_week.min' => 'Hours per week and days until exam must be positive numbers.',
                'days_until_exam.min' => 'Hours per week and days until exam must be positive numbers.',
            ]
        );

        $note = StudyNote::findOrFail($validated['study_note_id']);
        $profile = !empty($validated['study_profile_id'])
            ? StudyProfile::find($validated['study_profile_id'])
            : null;

        $plan->update([
            'study_profile_id' => $profile?->id,
            'study_note_id' => $note->id,
            'subject' => $note->subject,
            'hours_per_week' => (int) $validated['hours_per_week'],
            'days_until_exam' => (int) $validated['days_until_exam'],
            'plan_json' => $this->generatePlanData(
                $note,
                $profile,
                (int) $validated['hours_per_week'],
                (int) $validated['days_until_exam']
            ),
        ]);

        return redirect()
            ->route('plans.show', $plan)
            ->with('success', 'Weekly Study Plan updated.');
    }

    public function adjust(Request $request, WeeklyStudyPlan $plan): RedirectResponse
    {
        $feedback = trim((string) $request->input('practice_feedback', ''));

        if ($feedback === '') {
            return redirect()
                ->route('plans.show', $plan)
                ->withErrors(['practice_feedback' => 'Tell me how practice went to adjust your next three days.']);
        }

        $lower = strtolower($feedback);
        $isStruggle = str_contains($lower, 'struggl')
            || str_contains($lower, 'hard')
            || str_contains($lower, 'confus')
            || str_contains($lower, 'fail')
            || str_contains($lower, 'low');

        $topics = $this->extractTopics($plan->studyNote->content);
        $mainTopic = $topics[0] ?? $plan->studyNote->title;

        $adjusted = $isStruggle
            ? [
                'summary' => "Adjusted for struggle: added a focused Self-Explanation review on '{$mainTopic}' before your next Practice Testing block.",
                'days' => [
                    ['day' => 'Day 1', 'task' => "Review notes & self-explain: {$mainTopic}", 'technique' => 'Self-Explanation', 'duration' => '35 mins'],
                    ['day' => 'Day 2', 'task' => "Short spaced recall quiz on {$mainTopic}", 'technique' => 'Practice Testing', 'duration' => '30 mins'],
                    ['day' => 'Day 3', 'task' => "Mixed review with previous concepts", 'technique' => 'Spaced Practice', 'duration' => '40 mins'],
                ],
            ]
            : [
                'summary' => "Great progress! Added slightly harder edge-case practice questions for '{$mainTopic}' while keeping sessions under 50 minutes.",
                'days' => [
                    ['day' => 'Day 1', 'task' => "Interleaved problem set: {$mainTopic}", 'technique' => 'Interleaving', 'duration' => '40 mins'],
                    ['day' => 'Day 2', 'task' => "Why/How deep-dive questions on {$mainTopic}", 'technique' => 'Elaborative Questioning', 'duration' => '35 mins'],
                    ['day' => 'Day 3', 'task' => "Timed practice test (harder edge cases)", 'technique' => 'Practice Testing', 'duration' => '45 mins'],
                ],
            ];

        $plan->update([
            'practice_feedback' => $feedback,
            'adjusted_days_json' => $adjusted,
        ]);

        return redirect()
            ->route('plans.show', $plan)
            ->with('success', 'Next 3 days adjusted based on your practice feedback.');
    }

    public function destroy(WeeklyStudyPlan $plan): RedirectResponse
    {
        $plan->delete();

        return redirect()
            ->route('plans.index')
            ->with('success', 'Weekly Study Plan deleted.');
    }

    private function extractTopics(string $content): array
    {
        $lines = preg_split('/\r\n|\r|\n/', $content) ?: [];
        $topics = [];

        foreach ($lines as $line) {
            $clean = trim(ltrim($line, "-*#•0123456789. \t"));
            if (mb_strlen($clean) >= 4) {
                $heading = str_contains($clean, ':')
                    ? trim(explode(':', $clean, 2)[0])
                    : $clean;
                $topics[] = \Illuminate\Support\Str::limit($heading, 60);
            }
            if (count($topics) >= 8) {
                break;
            }
        }

        if (empty($topics)) {
            $topics[] = \Illuminate\Support\Str::limit(trim($content), 60);
        }

        return $topics;
    }

    private function generatePlanData(StudyNote $note, ?StudyProfile $profile, int $hoursPerWeek, int $daysUntilExam): array
    {
        $weeksCount = max(1, (int) ceil($daysUntilExam / 7));
        $totalMinutes = $hoursPerWeek * 60;
        $topics = $this->extractTopics($note->content);

        $tech1 = $profile?->recommended_technique_1 ?? self::EVIDENCE_TECHNIQUES[0];
        $tech2 = $profile?->recommended_technique_2 ?? self::EVIDENCE_TECHNIQUES[1];

        $weeks = [];
        for ($w = 1; $w <= $weeksCount; $w++) {
            $topicA = $topics[($w - 1) % count($topics)];
            $topicB = $topics[$w % count($topics)];
            $covered = $topicA === $topicB ? $topicA : "{$topicA}; {$topicB}";
            $mainTech = $w % 2 === 1 ? $tech1 : $tech2;
            $hasTest = ($w >= 2 || $weeksCount === 1) ? 'Yes' : 'No';

            $weeks[] = [
                'week' => "Week {$w}",
                'topics' => $covered,
                'technique' => $mainTech,
                'practice_test' => $hasTest,
                'total_time' => "{$totalMinutes} min",
            ];
        }

        $exampleDays = [
            ['day' => 'Monday', 'task' => "Initial review & self-explain: {$topics[0]}", 'technique' => $tech1, 'duration' => '40 mins'],
            ['day' => 'Wednesday', 'task' => "Flashcards & active recall: " . ($topics[1] ?? $topics[0]), 'technique' => 'Practice Testing', 'duration' => '35 mins'],
            ['day' => 'Friday', 'task' => "Spaced review & mixed practice", 'technique' => $tech2, 'duration' => '45 mins'],
            ['day' => 'Sunday', 'task' => "Weekly mini practice test & check-in", 'technique' => 'Practice Testing', 'duration' => '40 mins'],
        ];

        return [
            'weeks_count' => $weeksCount,
            'weeks' => $weeks,
            'example_week' => $exampleDays,
            'risk_note' => $profile
                ? "Tailored for {$profile->student_name} (Challenge: {$profile->challenge}). Daily blocks kept under 50 minutes."
                : 'Daily study blocks kept under 50 minutes with spaced review and practice tests.',
        ];
    }
}
