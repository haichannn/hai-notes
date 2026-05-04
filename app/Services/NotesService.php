<?php

namespace App\Services;

use App\Http\Resources\NotesCollection;
use App\Http\Resources\NotesResource;
use App\Repository\NotesRepositoryInterface;
use App\Services\NotesServiceInterface;
use App\Traits\ResponseTrait;
use Illuminate\Http\JsonResponse;

class NotesService implements NotesServiceInterface
{
    use ResponseTrait;

    public function __construct(
        protected NotesRepositoryInterface $repository
    ) {}

    // Get all notes
    public function getNotes(): JsonResponse
    {
        return $this->success(200, 'Notes fetched successfully', new NotesCollection($this->repository->list()));
    }

    // Get note by id
    public function getNoteById($id): JsonResponse
    {
        return $this->success(200, 'Notes fetched successfully', new NotesResource($this->repository->findById($id)));
    }

    // Add Note
    public function createNote(array $data): JsonResponse
    {
        return $this->success(201, 'Notes created successfully', new NotesResource($this->repository->create($data)));
    }

    // Update Note
    public function updateNote(array $data, $id): JsonResponse
    {
        $updated = $this->repository->update($data, $id);

        if ($updated) {
            return $this->success(200, 'Notes updated successfully', new NotesResource($this->repository->findById($id)));
        }
    }

    // Delete Note
    public function deleteNote($id): JsonResponse
    {
        $this->repository->remove($id);

        return $this->success(200, 'Notes deleted successfully');
    }
}
