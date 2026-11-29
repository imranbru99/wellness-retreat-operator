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
            'q' => 'wellness retreat operator sedona cohort spa',
            'a' => 'Redmesa runs cohort briefs, spa program desks, breathwork stacks, nutrition itineraries, amenity kit routing, and retreat-week support for Sedona guests.',
        ],
        [
            'q' => 'cohort brief rooms goals guest count',
            'a' => 'Redmesa stores spa windows and the first room hold with the brief.',
        ],
        [
            'q' => 'spa program desk therapist modalities',
            'a' => 'Spa jobs publish call times and quiet floors.',
        ],
        [
            'q' => 'nutrition itinerary dietary kitchen',
            'a' => 'Nutrition jobs attach dietary notes and kitchen windows.',
        ],
        [
            'q' => 'sedona oak creek verde valley service area',
            'a' => 'We serve Sedona, Village of Oak Creek, and Verde Valley campuses.',
        ],
        [
            'q' => 'cost price cohort brief estimate',
            'a' => 'Fees depend on days and guest count. Redmesa quotes after the brief.',
        ],
        [
            'q' => 'whatsapp wellness retreat cohort status',
            'a' => 'Message Redmesa on WhatsApp or call (928) 555-1404 for cohort status.',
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
            'blog' => "Write a concise blog post outline and intro for a wellness retreat operator about: {$prompt}",
            'description' => "Write a compelling service description for a wellness retreat operator: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a wellness retreat operator ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this wellness retreat operator operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Redmesa Wellness Retreats. We run Sedona cohorts and spa programs. Ask about planning - or call (928) 555-1404.';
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
                        'content' => 'You are the Redmesa Wellness Retreats assistant for a Sedona, AZ wellness retreat operator. Be concise about cohorts, spa programs, and nutrition. Never invent availability or medical guarantees.',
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
                            ['text' => "You are the Redmesa Wellness Retreats assistant for a Sedona, AZ wellness retreat operator. Be concise about cohorts, spa programs, and nutrition. Never invent availability or medical guarantees.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
