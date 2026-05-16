<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Notes\{
    StoreNotesRequest,
    UpdateNotesRequest
};
use App\Services\NotesServiceInterface;
use Illuminate\Http\{
    Response,
    JsonResponse
};

class NotesController extends Controller
{
    private $service;

    public function __construct(NotesServiceInterface $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $listNotesProcess = $this->service->getNotes();

        return response()->json(["data" => $listNotesProcess], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreNotesRequest $request): JsonResponse
    {
        $createNoteProcess = $this->service->createNote($request->validated());

        return response()->json(["data" => $createNoteProcess], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $showNotesProcess = $this->service->getNoteById($id);

        return response()->json(["data" => $showNotesProcess], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateNotesRequest $request, string $id): JsonResponse
    {
        $updateNotesProcess = $this->service->updateNote($request->validated(), $id);

        return response()->json(["data" => $updateNotesProcess], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): Response
    {
        $deleteNotesProcess = $this->service->deleteNote($id);

        return response()->noContent(204);
    }
}
