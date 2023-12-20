<?php

namespace App\Traits;

use App\Models\Note;
use Illuminate\Http\Request;

trait NoteTrait
{
    public function createOrUpdateNote(Request $request): Note|null
    {
        $note = null;

        if ($request->validated('note.id')) {
            $note = Note::firstOrCreate(
                [
                    'id' => $request->validated('note.id'),
                ],
                $request->validated('note')
            );

            if (!$note->wasRecentlyCreated) {
                $note->update(['other_note' => $request->validated('note.other_note')]);
                $note->save();
            }

        } elseif ($request->validated('note.other_note')) {
            $note = Note::create($request->validated('note'));
        }

        return $note;
    }
}
