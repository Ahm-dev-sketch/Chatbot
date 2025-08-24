<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\ChatSession;
use App\Models\ChatMessage;
use App\Services\GeminiClient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Tests\TestCase;

class ChatControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $user; // Define the user property with type hint

    protected function setUp(): void
    {
        parent::setUp();
        // Create a user for authentication
        $this->user = User::factory()->create();
    }

    public function test_send_message_creates_chat_session_and_message()
    {
        $this->actingAs($this->user);

        $response = $this->postJson('/api/chat', [
            'message' => 'Hello, AI!',
        ]);

        $response->assertStatus(Response::HTTP_OK);
        $this->assertDatabaseHas('chat_messages', [
            'content' => 'Hello, AI!',
            'role' => 'user',
        ]);
    }

    public function test_send_message_with_session_id()
    {
        $this->actingAs($this->user);
        $session = ChatSession::create(['id' => (string) Str::uuid(), 'user_id' => $this->user->id]);

        $response = $this->postJson('/api/chat', [
            'message' => 'Hello again!',
            'session_id' => $session->id,
        ]);

        $response->assertStatus(Response::HTTP_OK);
        $this->assertDatabaseHas('chat_messages', [
            'content' => 'Hello again!',
            'role' => 'user',
        ]);
    }

    public function test_send_message_without_authentication()
    {
        $response = $this->postJson('/api/chat', [
            'message' => 'Hello, AI!',
        ]);

        $response->assertStatus(Response::HTTP_UNAUTHORIZED);
    }
}
