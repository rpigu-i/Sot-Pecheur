<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PracticeDraftController extends Controller
{
    private const OBJECTIVES = [
        'mismatch' => 'Recognize a sender mismatch',
        'attachment' => 'Question an unexpected attachment',
        'routine' => 'Recognize an expected routine update',
    ];

    public static function available(Request $request): bool
    {
        return app()->environment('local') && in_array($request->server('REMOTE_ADDR'), ['127.0.0.1', '::1'], true);
    }

    public function index(Request $request)
    {
        abort_unless(self::available($request), 404);

        return view('practice.review', [
            'objectives' => self::OBJECTIVES,
            'configured' => filled(config('services.openai.key')),
            'draft' => $request->session()->get('practice.draft'),
        ]);
    }

    public function generate(Request $request)
    {
        abort_unless(self::available($request), 404);

        $key = config('services.openai.key');

        if (blank($key)) {
            return back()->withErrors(['generation' => 'Set OPENAI_API_KEY in the local environment to generate a draft.']);
        }

        $validated = $request->validate(['objective' => ['required', 'string', Rule::in(array_keys(self::OBJECTIVES))]]);
        $objective = $validated['objective'];
        $fields = ['subject', 'body', 'feedback'];

        try {
            $response = Http::withToken($key)->acceptJson()->connectTimeout(5)->timeout(20)
                ->post('https://api.openai.com/v1/responses', [
                    'model' => config('services.openai.model'),
                    'store' => false,
                    'max_output_tokens' => 600,
                    'instructions' => 'Write a classroom inbox exercise. The subject is a short exercise title. The body is a third-person description of the fictional message, never a sendable email or a quotation. Describe observable clues. Feedback explains those clues and a safe next action. Use the fictional organization Practice Office. Never supply links, email addresses, attachment payloads, brands, credentials, or instructions to the learner to click, open, or disclose information.',
                    'input' => self::OBJECTIVES[$objective],
                    'text' => ['format' => [
                        'type' => 'json_schema',
                        'name' => 'practice_scenario',
                        'strict' => true,
                        'schema' => [
                            'type' => 'object',
                            'properties' => array_fill_keys($fields, ['type' => 'string']),
                            'required' => $fields,
                            'additionalProperties' => false,
                        ],
                    ]],
                ]);
        } catch (ConnectionException) {
            return back()->withErrors(['generation' => 'OpenAI could not be reached. Try generating again.']);
        }

        $message = collect($response->json('output', []))->firstWhere('type', 'message');
        $part = collect($message['content'] ?? [])->firstWhere('type', 'output_text');
        $scenario = json_decode($part['text'] ?? '', true);

        if (! $response->successful() || $response->json('status') !== 'completed' || ! is_array($scenario)
            || Validator::make($scenario, [
                'subject' => ['required', 'string', 'max:100'],
                'body' => ['required', 'string', 'max:1000'],
                'feedback' => ['required', 'string', 'max:1000'],
            ])->fails()) {
            return back()->withErrors(['generation' => 'OpenAI did not return a usable draft. Check the API configuration or try again.']);
        }

        $request->session()->put('practice.draft', [
            'id' => (string) Str::uuid(),
            'scenario' => [
                'sender' => 'Practice Office exercise',
                'address' => 'exercise@practice-office.example',
                'subject' => $scenario['subject'],
                'body' => $scenario['body'],
                'feedback' => $scenario['feedback'],
                'answer' => $objective === 'routine' ? 'safe' : 'report',
            ],
        ]);

        return redirect()->route('practice.review');
    }

    public function approve(Request $request, string $draft)
    {
        abort_unless(self::available($request), 404);

        $pending = $request->session()->get('practice.draft');
        abort_unless(($pending['id'] ?? null) === $draft, 404);

        $request->session()->put('practice.approved.'.$draft, $pending['scenario']);
        $request->session()->forget('practice.draft');

        return redirect()->route('practice.index')->withFragment($draft);
    }
}
