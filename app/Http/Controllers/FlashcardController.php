<?php

namespace App\Http\Controllers;

use App\Models\Flashcard;
use App\Models\StudyNote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FlashcardController extends Controller
{
    public function index(): View
    {
        $flashcards = Flashcard::with('studyNote')->latest()->get();
        $notes = StudyNote::orderBy('subject')->get();

        return view('flashcards.index', compact('flashcards', 'notes'));
    }

    public function create(): View
    {
        $notes = StudyNote::orderBy('subject')->get();

        return view('flashcards.create', compact('notes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'study_note_id' => ['required', 'exists:study_notes,id'],
            'item_type' => ['required', 'in:flashcard,practice_question'],
            'difficulty' => ['required', 'in:easy,medium,hard'],
            'question' => ['required', 'string'],
            'answer' => ['required', 'string'],
            'source_citation' => ['nullable', 'string', 'max:255'],
        ]);

        $note = StudyNote::findOrFail($validated['study_note_id']);
        $validated['source_citation'] = $validated['source_citation'] ?: "Source - {$note->title}";

        Flashcard::create($validated);

        return redirect()
            ->route('flashcards.index')
            ->with('success', 'Flashcard / Practice Question created.');
    }

    public function show(Flashcard $flashcard): View
    {
        $flashcard->load('studyNote');

        return view('flashcards.show', compact('flashcard'));
    }

    public function edit(Flashcard $flashcard): View
    {
        $notes = StudyNote::orderBy('subject')->get();

        return view('flashcards.edit', compact('flashcard', 'notes'));
    }

    public function update(Request $request, Flashcard $flashcard): RedirectResponse
    {
        $validated = $request->validate([
            'study_note_id' => ['required', 'exists:study_notes,id'],
            'item_type' => ['required', 'in:flashcard,practice_question'],
            'difficulty' => ['required', 'in:easy,medium,hard'],
            'question' => ['required', 'string'],
            'answer' => ['required', 'string'],
            'source_citation' => ['required', 'string', 'max:255'],
        ]);

        $flashcard->update($validated);

        return redirect()
            ->route('flashcards.index')
            ->with('success', 'Flashcard / Practice Question updated.');
    }

    public function destroy(Flashcard $flashcard): RedirectResponse
    {
        $flashcard->delete();

        return redirect()
            ->route('flashcards.index')
            ->with('success', 'Flashcard / Practice Question deleted.');
    }

    public function generateFromNote(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'study_note_id' => ['required', 'exists:study_notes,id'],
        ]);

        $note = StudyNote::findOrFail($validated['study_note_id']);
        $lines = array_values(array_filter(
            array_map(fn ($l) => trim(ltrim($l, "-*#• \t")), preg_split('/\r\n|\r|\n/', $note->content) ?: []),
            fn ($l) => mb_strlen($l) >= 8
        ));

        $created = 0;
        foreach (array_slice($lines, 0, 5) as $idx => $line) {
            $parts = explode(':', $line, 2);
            $question = count($parts) === 2
                ? 'Explain: ' . trim($parts[0])
                : "What does your note say about point #" . ($idx + 1) . '?';
            $answer = count($parts) === 2 ? trim($parts[1]) : $line;

            Flashcard::create([
                'study_note_id' => $note->id,
                'item_type' => $idx < 3 ? 'flashcard' : 'practice_question',
                'difficulty' => ['easy', 'medium', 'hard'][$idx % 3],
                'question' => $question,
                'answer' => $answer,
                'source_citation' => "Source - {$note->title}",
            ]);
            $created++;
        }

        return redirect()
            ->route('flashcards.index')
            ->with('success', "Generated {$created} grounded items from '{$note->title}'.");
    }
}
