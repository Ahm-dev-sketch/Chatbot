<?php

namespace Tests\Feature;

use App\Services\GeminiClient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GeminiClientTest extends TestCase
{
    use RefreshDatabase;

    protected GeminiClient $geminiClient;

    protected function setUp(): void
    {
        parent::setUp();
        $this->geminiClient = new GeminiClient();
    }

    public function test_generate_content_success()
    {
        $messages = [
            ['role' => 'user', 'content' => 'Hello, AI!'],
            ['role' => 'assistant', 'content' => 'Hello! How can I assist you?']
        ];

        $response = $this->geminiClient->generate($messages);

        $this->assertArrayHasKey('text', $response);
        $this->assertArrayHasKey('latency', $response);
    }

    public function test_generate_content_with_invalid_messages()
    {
        $messages = [
            ['role' => 'user', 'content' => 'Hello, AI!'],
            ['role' => 'invalid_role', 'content' => 'This should be ignored.']
        ];

        $response = $this->geminiClient->generate($messages);

        $this->assertArrayHasKey('text', $response);
        $this->assertArrayHasKey('latency', $response);
    }

    public function test_generate_content_with_empty_messages()
    {
        $response = $this->geminiClient->generate([]);

        $this->assertArrayHasKey('text', $response);
        $this->assertArrayHasKey('latency', $response);
    }
}
