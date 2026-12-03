<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PracticeInboxController extends Controller
{
    private const SCENARIOS = [
        'sender-mismatch' => [
            'sender' => 'Practice Workplace Support',
            'address' => 'support@practice-external.example',
            'subject' => 'Message claiming to be from Workplace Support',
            'body' => 'This exercise message claims to come from your internal help desk and asks you to open an unexpected attachment. Your fictional company uses practice-office.example for staff email.',
            'answer' => 'report',
            'feedback' => 'The sender uses a different domain from the fictional company and the attachment was unexpected. Report the message. If you need to verify the request, contact support through the company directory.',
        ],
        'expected-update' => [
            'sender' => 'Practice Project Team',
            'address' => 'projects@practice-office.example',
            'subject' => 'Notes from today’s scheduled meeting',
            'body' => 'This exercise message follows a meeting you attended. The project team says the notes are in the usual shared workspace. The message contains no links, attachments, or requests for information.',
            'answer' => 'safe',
            'feedback' => 'The message matches an event you expected and points to a workspace you already know how to reach. Open the workspace using your usual bookmark.',
        ],
    ];

    public function index(Request $request)
    {
        return view('practice.inbox', [
            'scenarios' => self::SCENARIOS + $request->session()->get('practice.approved', []),
            'answers' => $request->session()->get('practice.answers', []),
            'canReview' => PracticeDraftController::available($request),
        ]);
    }

    public function answer(Request $request, string $scenario)
    {
        $scenarios = self::SCENARIOS + $request->session()->get('practice.approved', []);
        abort_unless(isset($scenarios[$scenario]), 404);

        $validated = $request->validate([
            'decision' => ['required', 'string', Rule::in(['report', 'safe'])],
        ]);

        $answerKey = 'practice.answers.'.$scenario;

        if (! $request->session()->has($answerKey)) {
            $request->session()->put($answerKey, $validated['decision']);
        }

        return redirect()->route('practice.index')->withFragment($scenario);
    }
}
