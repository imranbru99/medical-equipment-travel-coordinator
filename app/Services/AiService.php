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
            'q' => 'medical equipment travel coordinator houston airline device lodging',
            'a' => 'Rigpass runs kit briefs, airline-match desks, voyage itinerary stacks, device routing, clinical lodging logistics, and travel-week support for Houston clinics.',
        ],
        [
            'q' => 'kit brief devices airlines access',
            'a' => 'Rigpass stores airline windows and the first kit hold with the brief.',
        ],
        [
            'q' => 'airline match desk hold device notes',
            'a' => 'Match jobs publish hold times and device notes.',
        ],
        [
            'q' => 'voyage itinerary device schedule backup',
            'a' => 'Voyage jobs store device notes and schedule backups.',
        ],
        [
            'q' => 'houston sugar land woodlands med center service area',
            'a' => 'We serve Houston, Gulf Coast, and Texas clinical equipment travel corridors.',
        ],
        [
            'q' => 'cost price medical equipment travel estimate',
            'a' => 'Fees depend on days and device depth. Rigpass quotes after the brief.',
        ],
        [
            'q' => 'whatsapp clinical voyage status',
            'a' => 'Message Rigpass on WhatsApp or call (713) 555-5103 for trip status.',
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
            'blog' => "Write a concise blog post outline and intro for a medical equipment travel coordinator about: {$prompt}",
            'description' => "Write a compelling service description for a medical equipment travel coordinator: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a medical equipment travel coordinator ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this medical equipment travel coordinator operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Rigpass Clinical Voyages. We run Houston medical equipment travel and airline holds. Ask about planning - or call (713) 555-5103.';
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
                        'content' => 'You are the Rigpass Clinical Voyages assistant for a Houston, TX medical equipment travel coordinator. Be concise about kits, airlines, and device routing. Never invent medical advice, airline policy guarantees, or legal advice.',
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
                            ['text' => "You are the Rigpass Clinical Voyages assistant for a Houston, TX medical equipment travel coordinator. Be concise about kits, airlines, and device routing. Never invent medical advice, airline policy guarantees, or legal advice.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
