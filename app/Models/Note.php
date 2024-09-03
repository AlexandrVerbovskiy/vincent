<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class Note extends Model
{
    use HasFactory;

    protected $table = 'notes';

    protected $fillable = [
        'other_note',
        'authority_number',
        'taxation_number',
        'company_number',
    ];

    public function createOrUpdate(Request $request): int|null
    {
        $note = null;

        if ($request->has('note.id') && $request->has('note.other_note')) {
            $note = $this->find($request->validated('note.id'));
            $note->update(['other_note' => $request->input('note.other_note')]);
        } elseif ($request->filled('note.other_note')) {
            $note = $this->create([
                'other_note' => $request->input('note.other_note'),
            ]);
        }

        return $note ? $note->id : null;
    }
}
