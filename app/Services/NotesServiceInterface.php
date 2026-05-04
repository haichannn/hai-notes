<?php

namespace App\Services;

use Illuminate\Http\JsonResponse;

interface NotesServiceInterface
{
    public function getNotes(): JsonResponse;
    public function getNoteById(string $id): JsonResponse;
    public function createNote(array $data): JsonResponse;
    public function updateNote(array $data, string $id): JsonResponse;
    public function deleteNote(string $id): JsonResponse;
}
