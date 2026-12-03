<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PracticeDraftTest extends TestCase
{
    public function test_draft_requires_approval_before_it_appears_in_the_inbox(): void
    {
        $this->app->instance('env', 'local');
        config(['services.openai.key' => 'test-key']);
        $this->withSession(['_token' => 'practice-test-token'])
            ->withHeader('X-CSRF-TOKEN', 'practice-test-token');

        Http::fake([
            'api.openai.com/v1/responses' => Http::response([
                'status' => 'completed',
                'output' => [[
                    'type' => 'message',
                    'content' => [[
                        'type' => 'output_text',
                        'text' => json_encode([
                            'subject' => 'Generated practice scenario',
                            'body' => 'The fictional message mentions a routine meeting.',
                            'feedback' => 'Check that the meeting matches your calendar.',
                        ]),
                    ]],
                ]],
            ]),
        ]);

        $this->post(route('practice.generate'), ['objective' => 'routine'])
            ->assertRedirect(route('practice.review'))
            ->assertSessionHas('practice.draft.scenario.answer', 'safe');

        $draft = session('practice.draft.id');
        $this->get(route('practice.review'))->assertOk()->assertSee('Generated practice scenario');
        $this->get(route('practice.index'))->assertDontSee('Generated practice scenario');
        $this->post(route('practice.approve', $draft))->assertRedirect();
        $this->get(route('practice.index'))->assertSee('Generated practice scenario');
        $this->post(route('practice.answer', $draft), ['decision' => 'safe'])->assertRedirect();
        $this->get(route('practice.index'))->assertSee('Check that the meeting matches your calendar.');
    }

    public function test_review_is_only_available_in_the_local_environment(): void
    {
        $this->get(route('practice.review'))->assertNotFound();
        $this->post(route('practice.generate'), ['objective' => 'routine'])->assertNotFound();
    }
}
