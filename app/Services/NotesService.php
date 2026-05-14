<?php

namespace App\Services;

use App\Http\Resources\{
    NotesCollection,
    NotesResource
};
use App\Repository\NotesRepositoryInterface;
use App\Services\NotesServiceInterface;

class NotesService implements NotesServiceInterface
{
    private $repository;

    public function __construct(NotesRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    // Get all notes
    public function getNotes(): NotesCollection
    {
        return new NotesCollection($this->repository->list());
    }

    // Get note by id
    public function getNoteById(string $id): NotesResource
    {
        return new NotesResource($this->repository->findById($id));
    }

    // Add Note
    public function createNote(array $data): NotesResource
    {
        return new NotesResource($this->repository->create($data));
    }

    // Update Note
    public function updateNote(array $data, string $id): NotesResource
    {
        $this->repository->update($data, $id);

        return new NotesResource($this->repository->findById($id));
    }

    // Delete Note
    public function deleteNote(string $id): bool
    {
        return $this->repository->remove($id);
    }
}
