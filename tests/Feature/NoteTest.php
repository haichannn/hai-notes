<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class NoteTest extends TestCase
{
    // Basic get notes test
    public function test_get_all_notess()
    {
        $response = $this->get('/api/notes');
        $response->assertStatus(200);
    }

    // Basic get note by id test
    public function test_get_note_by_id()
    {
        $response = $this->get('/api/notes/7');
        $response->assertStatus(200);
    }

    // Get note by id not found test
    public function test_get_note_id_is_not_found()
    {
        $response = $this->get('/api/notes/999');
        $response->assertStatus(404);
    }

    // Get note by invalid id
    public function test_get_note_by_invalid_id()
    {
        $response = $this->get('/api/notes/abc');
        $response->assertStatus(404);
    }


}
