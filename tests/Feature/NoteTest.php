<?php

namespace Tests\Feature;

use App\Models\Notes;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class NoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_get_their_own_notes()
    {
        $user = User::factory()->create();
        Notes::factory()->count(3)->create(['user_id' => $user->id]);

        $otherUser = User::factory()->create();
        Notes::factory()->count(2)->create(['user_id' => $otherUser->id]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/notes');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');
    }

    public function test_user_can_create_note()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $payload = [
            'title' => 'Test Note',
            'content' => 'Test Content'
        ];

        $response = $this->postJson('/api/notes', $payload);

        $response->assertStatus(201);
        $this->assertDatabaseHas('notes', [
            'user_id' => $user->id,
            'title' => 'Test Note'
        ]);
    }

    public function test_user_can_view_their_own_note()
    {
        $user = User::factory()->create();
        $note = Notes::factory()->create(['user_id' => $user->id]);

        Sanctum::actingAs($user);

        $response = $this->getJson("/api/notes/{$note->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.title', $note->title);
    }

    public function test_user_cannot_view_others_note()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $note = Notes::factory()->create(['user_id' => $otherUser->id]);

        Sanctum::actingAs($user);

        $response = $this->getJson("/api/notes/{$note->id}");

        $response->assertStatus(403);
    }

    public function test_user_can_update_their_own_note()
    {
        $user = User::factory()->create();
        $note = Notes::factory()->create(['user_id' => $user->id]);

        Sanctum::actingAs($user);

        $payload = ['title' => 'Updated Title'];

        $response = $this->patchJson("/api/notes/{$note->id}", $payload);

        $response->assertStatus(200);
        $this->assertDatabaseHas('notes', [
            'id' => $note->id,
            'title' => 'Updated Title'
        ]);
    }

    public function test_user_cannot_update_others_note()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $note = Notes::factory()->create(['user_id' => $otherUser->id]);

        Sanctum::actingAs($user);

        $payload = ['title' => 'Updated Title'];

        $response = $this->patchJson("/api/notes/{$note->id}", $payload);

        $response->assertStatus(403);
    }

    public function test_user_can_delete_their_own_note()
    {
        $user = User::factory()->create();
        $note = Notes::factory()->create(['user_id' => $user->id]);

        Sanctum::actingAs($user);

        $response = $this->deleteJson("/api/notes/{$note->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('notes', ['id' => $note->id]);
    }

    public function test_user_cannot_delete_others_note()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $note = Notes::factory()->create(['user_id' => $otherUser->id]);

        Sanctum::actingAs($user);

        $response = $this->deleteJson("/api/notes/{$note->id}");

        $response->assertStatus(403);
    }
}
