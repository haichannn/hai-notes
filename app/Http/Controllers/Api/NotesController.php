<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNotesRequest;
use App\Http\Requests\UpdateNotesRequest;
use App\Services\NotesServiceInterface;
use Illuminate\Http\JsonResponse;

class NotesController extends Controller
{
    public function __construct(
        protected NotesServiceInterface $service
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return $this->service->getNotes();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreNotesRequest $request): JsonResponse
    {
        return $this->service->createNote($request->validated());
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        return $this->service->getNoteById($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateNotesRequest $request, string $id): JsonResponse
    {
        return $this->service->updateNote($request->validated(), $id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        return $this->service->deleteNote($id);
    }
}
