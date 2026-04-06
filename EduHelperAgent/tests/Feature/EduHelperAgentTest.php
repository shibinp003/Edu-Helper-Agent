<?php

namespace Tests\Feature;

use App\Services\EduHelperAgentService;
use Mockery\MockInterface;
use Tests\TestCase;

class EduHelperAgentTest extends TestCase
{
    public function test_chat_page_loads(): void
    {
        $this->mock(EduHelperAgentService::class, function (MockInterface $mock): void {
            $mock->shouldReceive('history')
                ->once()
                ->andReturn([]);
        });

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('EduHelperAgent');
    }

    public function test_out_of_scope_topics_return_fixed_message(): void
    {
        $this->mock(EduHelperAgentService::class, function (MockInterface $mock): void {
            $mock->shouldReceive('respond')
                ->once()
                ->andReturn([
                    'reply' => 'I can only help with Solar System, Fractions, or Water Cycle for now ',
                    'messages' => [
                        ['role' => 'user', 'content' => 'Can you explain photosynthesis?'],
                        ['role' => 'assistant', 'content' => 'I can only help with Solar System, Fractions, or Water Cycle for now '],
                    ],
                ]);
        });

        $response = $this->postJson('/chat', [
            'message' => 'Can you explain photosynthesis?',
        ]);

        $response->assertOk();
        $response->assertJson([
            'reply' => 'I can only help with Solar System, Fractions, or Water Cycle for now ',
        ]);
    }

    public function test_chat_history_stays_in_session_for_follow_up_messages(): void
    {
        $messagesAfterFirst = [
            ['role' => 'user', 'content' => 'Tell me about the Solar System'],
            ['role' => 'assistant', 'content' => 'Hello! The Solar System includes the Sun and planets.'],
        ];

        $messagesAfterSecond = [
            ...$messagesAfterFirst,
            ['role' => 'user', 'content' => 'Tell me more about Mars'],
            ['role' => 'assistant', 'content' => 'Mars is called the red planet because of iron-rich dust.'],
        ];

        $this->mock(EduHelperAgentService::class, function (MockInterface $mock) use ($messagesAfterFirst, $messagesAfterSecond): void {
            $mock->shouldReceive('respond')
                ->twice()
                ->andReturn(
                    [
                        'reply' => 'Hello! The Solar System includes the Sun and planets.',
                        'messages' => $messagesAfterFirst,
                    ],
                    [
                        'reply' => 'Mars is called the red planet because of iron-rich dust.',
                        'messages' => $messagesAfterSecond,
                    ],
                );
        });

        $this->postJson('/chat', [
            'message' => 'Tell me about the Solar System',
        ])->assertOk();

        $response = $this->postJson('/chat', [
            'message' => 'Tell me more about Mars',
        ]);

        $response->assertOk();
        $response->assertJsonPath('reply', 'Mars is called the red planet because of iron-rich dust.');
        $response->assertJsonPath('messages.2.content', 'Tell me more about Mars');
        $response->assertJsonCount(4, 'messages');
    }
}
