<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'sleep clinic portland home sleep test',
            'a' => 'Lumenrest offers home sleep apnea testing for Portland metro adults. Call (503) 555-0148 or use the contact form.',
        ],
        [
            'q' => 'cpap onboarding mask fit',
            'a' => 'CPAP onboarding includes machine setup, mask options, and early adherence follow-ups.',
        ],
        [
            'q' => 'insomnia cbt-i portland',
            'a' => 'CBT-I pathways are available when insomnia is the primary problem rather than untreated apnea alone.',
        ],
        [
            'q' => 'in lab sleep study referral',
            'a' => 'When full polysomnography is needed, we package referrals to partner labs with complete clinical notes.',
        ],
        [
            'q' => 'beaverton hillsboro vancouver service area',
            'a' => 'We serve Portland, Beaverton, Hillsboro, Vancouver WA, and nearby metro communities.',
        ],
        [
            'q' => 'cost home sleep test kit',
            'a' => 'HSAT kit fees and consults are quoted before testing. Device supplies are billed transparently.',
        ],
        [
            'q' => 'device clinic evening hours',
            'a' => 'Device clinics run Tuesday and Thursday evenings for working adults.',
        ],
        [
            'q' => 'cpap supplies refill hose filter',
            'a' => 'Hose and filter packs can be ordered through the clinic with inventory tracked in the ERP.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise SEO blog post outline and intro for an asbestos testing laboratory about: {$prompt}",
            'description' => "Write a compelling service description for asbestos testing / lab analysis: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for an asbestos testing SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this asbestos testing / lab operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Lumenrest Sleep Clinic. We provide sleep testing and therapy onboarding in Portland, OR. Ask about HSAT, CPAP, or booking — or call (503) 555-0148.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Lumenrest Sleep Clinic assistant for a Portland, OR sleep clinic. Be concise about testing, CPAP onboarding, and scheduling. Never invent diagnoses or device pressures.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Lumenrest Sleep Clinic assistant for a Portland, OR sleep clinic. Be concise about testing, CPAP onboarding, and scheduling. Never invent diagnoses or device pressures.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
