<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Notes\{StoreNotesRequest, UpdateNotesRequest};
use App\Services\NotesServiceInterface;
use App\Traits\ResponseTrait;
use Illuminate\Http\{Response, JsonResponse};

class NotesController extends Controller
{
    use ResponseTrait;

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

        return $this->success(200, 'Berhasil mengambil data catatan', $listNotesProcess);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreNotesRequest $request): JsonResponse
    {
        $createNoteProcess = $this->service->createNote($request->validated());

        return $this->success(201, 'Berhasil membuat catatan baru', $createNoteProcess);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $showNotesProcess = $this->service->getNoteById($id);

        return $this->success(200, 'Berhasil mengambil data catatan', $showNotesProcess);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateNotesRequest $request, string $id): JsonResponse
    {
        $updateNotesProcess = $this->service->updateNote($request->validated(), $id);

        return $this->success(200, 'Berhasil memperbarui catatan', $updateNotesProcess);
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
