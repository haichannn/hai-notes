<?php

namespace App\Services;

use App\Http\Resources\{
    NotesCollection,
    NotesResource
};
use App\Models\Notes;
use Illuminate\Support\Facades\Auth;

class NotesService
{
    private $model;

    public function __construct(Notes $model)
    {
        $this->model = $model;
    }

    // Get all notes for the authenticated user
    public function getNotes(): NotesCollection
    {
        return new NotesCollection(Auth::user()->notes);
    }

    // Get note by instance (already authorized by Policy in Controller)
    public function getNote(Notes $note): NotesResource
    {
        return new NotesResource($note);
    }

    // Add Note for the authenticated user
    public function createNote(array $data): NotesResource
    {
        $note = Auth::user()->notes()->create($data);

        return new NotesResource($note);
    }

    // Update Note
    public function updateNote(array $data, Notes $note): NotesResource
    {
        $note->update($data);

        return new NotesResource($note);
    }

    // Delete Note
    public function deleteNote(Notes $note): bool
    {
        return $note->delete();
    }
}
