<?php

namespace App\Repository;

use App\Models\Notes;
use App\Repository\NotesRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Collection;

class NotesRepository implements NotesRepositoryInterface
{
    private $model;

    public function __construct(Notes $model)
    {
        $this->model = $model;
    }

    public function list(): Collection
    {
        return $this->model->all();
    }

    public function create(array $data): Model
    {
        return $this->model->create($data);
    }

    public function findById($id): Model
    {
        $findNote = $this->model->find($id);

        if (!$findNote) {
            throw new HttpResponseException(response()->noContent(404));
        }

        return $findNote;
    }

    public function update(array $data, $id): bool
    {
        return $this->findById($id)->update($data);
    }

    public function remove($id): bool
    {
        return $this->findById($id)->delete();
    }
}
