<?php

namespace App\Http\Controllers;

use App\Models\StudyProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProfileController extends Controller
{
    public function index(): View
    {
        $profiles = StudyProfile::latest()->get();

        return view('profiles.index', compact('profiles'));
    }

    public function create(): View
    {
        return view('profiles.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProfile($request);
        $analysis = $this->buildProfileAnalysis($validated);

        $profile = StudyProfile::create(array_merge($validated, $analysis));

        return redirect()
            ->route('profiles.show', $profile)
            ->with('success', 'Study Habit Profile created successfully.');
    }

    public function show(StudyProfile $profile): View
    {
        return view('profiles.show', compact('profile'));
    }

    public function edit(StudyProfile $profile): View
    {
        return view('profiles.edit', compact('profile'));
    }

    public function update(Request $request, StudyProfile $profile): RedirectResponse
    {
        $validated = $this->validateProfile($request);
        $analysis = $this->buildProfileAnalysis($validated);

        $profile->update(array_merge($validated, $analysis));

        return redirect()
            ->route('profiles.show', $profile)
            ->with('success', 'Study Habit Profile updated successfully.');
    }

    public function destroy(StudyProfile $profile): RedirectResponse
    {
        $profile->delete();

        return redirect()
            ->route('profiles.index')
            ->with('success', 'Study Habit Profile deleted.');
    }

    private function validateProfile(Request $request): array
    {
        return $request->validate([
            'student_name' => ['required', 'string', 'max:120'],
            'challenge' => ['required', 'string', 'max:255'],
            'learning_preference' => ['required', 'string', 'max:255'],
            'self_testing' => ['required', 'string', 'max:255'],
            'focus_duration' => ['required', 'string', 'max:120'],
            'distraction' => ['required', 'string', 'max:255'],
            'break_frequency' => ['required', 'string', 'max:120'],
            'academic_goal' => ['required', 'string', 'max:255'],
        ]);
    }

    private function buildProfileAnalysis(array $data): array
    {
        $tech1 = str_contains(strtolower($data['self_testing']), 'reread')
            ? 'Practice Testing'
            : 'Self-Explanation';

        $tech2 = str_contains(strtolower($data['challenge']), 'procrastinat') || str_contains(strtolower($data['challenge']), 'time')
            ? 'Spaced Practice'
            : 'Elaborative Questioning';

        if ($tech1 === $tech2) {
            $tech2 = 'Interleaving';
        }

        $habits = "Focus window: {$data['focus_duration']} with breaks {$data['break_frequency']}. "
            . "Current comprehension check: {$data['self_testing']}.";

        $strengths = "Clear academic goal ({$data['academic_goal']}) and preference for {$data['learning_preference']} "
            . "(used only to choose presentation format, not a fixed learning style).";

        $risks = "Main challenge: {$data['challenge']}. Primary distraction: {$data['distraction']}. "
            . "Passive review habits may reduce long-term retention unless replaced with active recall.";

        return [
            'recommended_technique_1' => $tech1,
            'recommended_technique_2' => $tech2,
            'habits_summary' => $habits,
            'strengths' => $strengths,
            'risks' => $risks,
        ];
    }
}
