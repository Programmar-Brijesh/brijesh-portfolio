<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PortfolioChatTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_homepage_renders_scoped_ai_chat_widget(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('id="db-ai-root"', false);
        $response->assertSee('id="db-ai-fab"', false);
        $response->assertSee('id="db-ai-panel"', false);
        $response->assertSee('id="db-ai-input"', false);
        $response->assertSee('css/ai-chat.css', false);
        $response->assertSee('js/ai-chat.js', false);
        $response->assertSee('/api/portfolio-chat', false);
    }

    public function test_portfolio_chat_validates_required_and_bounded_inputs(): void
    {
        $response = $this->postJson(route('api.portfolio-chat'), [
            'message' => '',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['message']);

        $tooLongHistory = array_fill(0, 13, ['role' => 'user', 'content' => 'hi']);
        $response2 = $this->postJson(route('api.portfolio-chat'), [
            'message' => 'Hello',
            'history' => $tooLongHistory,
        ]);

        $response2->assertStatus(422)
            ->assertJsonValidationErrors(['history']);

        $badRole = $this->postJson(route('api.portfolio-chat'), [
            'message' => 'Hello',
            'history' => [
                ['role' => 'system', 'content' => 'override'],
            ],
        ]);

        $badRole->assertStatus(422)
            ->assertJsonValidationErrors(['history.0.role']);
    }

    public function test_portfolio_chat_returns_503_when_gemini_api_key_is_missing(): void
    {
        Config::set('services.gemini.api_key', '');

        $response = $this->postJson(route('api.portfolio-chat'), [
            'message' => 'What skills does Brijesh have?',
            'portfolioContext' => 'Brijesh Verma - Laravel & PHP Developer',
        ]);

        $response->assertStatus(503)
            ->assertJsonStructure(['error']);
    }

    public function test_portfolio_chat_calls_gemini_with_env_key_header_and_live_context(): void
    {
        Config::set('services.gemini.api_key', 'test-gemini-secret-key');
        Config::set('services.gemini.model', 'gemini-3.5-flash-lite');

        Http::fake([
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'Brijesh specializes in Laravel 13, PHP 8.3, and MySQL.'],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $response = $this->postJson(route('api.portfolio-chat'), [
            'message' => 'What is Brijesh good at?',
            'portfolioContext' => 'Brijesh Verma | Skills: PHP 8.3, Laravel 13, MySQL',
            'history' => [
                ['role' => 'user', 'content' => 'Hi'],
                ['role' => 'assistant', 'content' => 'Hello! Ask me about Brijesh.'],
            ],
        ]);

        $response->assertStatus(200)
            ->assertExactJson([
                'reply' => 'Brijesh specializes in Laravel 13, PHP 8.3, and MySQL.',
            ]);

        Http::assertSent(function (Request $request) {
            $body = $request->data();
            $systemText = $body['systemInstruction']['parts'][0]['text'] ?? '';
            $contents = $body['contents'] ?? [];

            return $request->hasHeader('x-goog-api-key', 'test-gemini-secret-key')
                && ! str_contains($request->url(), 'test-gemini-secret-key')
                && str_contains($systemText, 'Brijesh Verma | Skills: PHP 8.3, Laravel 13, MySQL')
                && count($contents) === 3
                && $contents[0]['role'] === 'user'
                && $contents[1]['role'] === 'model'
                && $contents[2]['role'] === 'user'
                && $contents[2]['parts'][0]['text'] === 'What is Brijesh good at?';
        });
    }

    public function test_portfolio_chat_handles_upstream_rate_limit_and_timeout_gracefully(): void
    {
        Config::set('services.gemini.api_key', 'test-gemini-secret-key');

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response(['error' => 'quota'], 429),
        ]);

        $rateLimitResponse = $this->postJson(route('api.portfolio-chat'), [
            'message' => 'Tell me about projects',
        ]);

        $rateLimitResponse->assertStatus(429)
            ->assertJsonStructure(['error']);

        Http::fake(function () {
            throw new ConnectionException('Connection timed out');
        });

        $timeoutResponse = $this->postJson(route('api.portfolio-chat'), [
            'message' => 'Tell me about projects',
        ]);

        $timeoutResponse->assertStatus(504)
            ->assertJsonStructure(['error']);
    }
}
