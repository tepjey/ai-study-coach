<?php

namespace App\Http\Controllers;

use App\Models\StudyNote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyNoteController extends Controller
{
    public function index(): View
    {
        $notes = StudyNote::latest()->get();

        return view('notes.index', compact('notes'));
    }

    public function create(): View
    {
        return view('notes.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:180'],
            'content' => ['required', 'string', 'min:10'],
        ]);

        $note = StudyNote::create($validated);

        return redirect()
            ->route('notes.show', $note)
            ->with('success', 'Study Note saved successfully.');
    }

    public function show(StudyNote $note): View
    {
        return view('notes.show', compact('note'));
    }

    public function edit(StudyNote $note): View
    {
        return view('notes.edit', compact('note'));
    }

    public function update(Request $request, StudyNote $note): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:180'],
            'content' => ['required', 'string', 'min:10'],
        ]);

        $note->update($validated);

        return redirect()
            ->route('notes.show', $note)
            ->with('success', 'Study Note updated successfully.');
    }

    public function destroy(StudyNote $note): RedirectResponse
    {
        $note->delete();

        return redirect()
            ->route('notes.index')
            ->with('success', 'Study Note deleted.');
    }
}
