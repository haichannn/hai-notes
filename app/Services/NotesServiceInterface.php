<?php

namespace App\Services;

use App\Http\Resources\NotesCollection;
use App\Http\Resources\NotesResource;

interface NotesServiceInterface
{
    public function getNotes(): NotesCollection;
    public function getNoteById(string $id): NotesResource;
    public function createNote(array $data): NotesResource;
    public function updateNote(array $data, string $id): NotesResource;
    public function deleteNote(string $id): bool;
}
