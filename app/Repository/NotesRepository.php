<?php

namespace App\Repository;

use App\Exceptions\CustomException;
use App\Models\Notes;
use App\Repository\NotesRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class NotesRepository implements NotesRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected Notes $model
    ) {}

    /**
     * List all notes
     *
     * @return Collection
     */
    public function list(): Collection
    {
        return $this->model->all();
    }

    /**
     * Create a new notes
     *
     * @return Model
     */
    public function create(array $data): Model
    {
        return $this->model->create($data);
    }

    /**
     * Find note by id
     *
     * @return Model
     */
    public function findById($id): Model
    {
        $findNote = $this->model->find($id);

        if (!$findNote) {
            throw new CustomException('Note not found', 404);
        }

        return $findNote;
    }

    /**
     * Update note
     *
     * @return bool
     */
    public function update(array $data, $id): bool
    {
        return $this->findById($id)->update($data);
    }

    /**
     * Remove note
     *
     * @return bool
     */
    public function remove($id): bool
    {
        return $this->findById($id)->delete();
    }
}
