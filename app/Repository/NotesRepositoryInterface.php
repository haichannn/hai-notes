<?php

namespace App\Repository;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

interface NotesRepositoryInterface
{
    public function list(): Collection;
    public function create(array $data): Model;
    public function findById($id): Model;
    public function update(array $data, $id): bool;
    public function remove($id): bool;
}
