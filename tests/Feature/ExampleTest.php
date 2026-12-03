<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     *
     * @return void
     */
    public function testBasicTest()
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Practice inbox')
            ->assertSee('0 of 2 reviewed')
            ->assertDontSee('The sender uses a different domain');
    }

    public function test_practice_inbox_shows_feedback_and_tracks_progress(): void
    {
        $this->post(route('practice.answer', 'sender-mismatch'), ['decision' => 'report'])
            ->assertRedirect(route('practice.index').'#sender-mismatch');

        $this->post(route('practice.answer', 'expected-update'), ['decision' => 'report'])
            ->assertRedirect(route('practice.index').'#expected-update');

        $this->get(route('practice.index'))
            ->assertOk()
            ->assertSee('2 of 2 reviewed')
            ->assertSee('Correct.')
            ->assertSee('Review this clue.');
    }

    public function test_practice_inbox_rejects_unknown_scenarios_and_invalid_decisions(): void
    {
        $this->post(route('practice.answer', 'unknown'), ['decision' => 'safe'])
            ->assertNotFound();

        $this->post(route('practice.answer', 'sender-mismatch'), ['decision' => 'later'])
            ->assertSessionHasErrors('decision')
            ->assertSessionMissing('practice.answers.sender-mismatch');
    }
}
