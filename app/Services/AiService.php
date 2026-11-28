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
            'q' => 'live shrimp houma dawn hold',
            'a' => 'Tidewell takes dawn holds for live shrimp when tank counts allow. Call (337) 555-0187 or reserve online.',
        ],
        [
            'q' => 'minnows crabs live bait louisiana',
            'a' => 'We stock minnows and seasonal crabs with aeration notes for ramp transport.',
        ],
        [
            'q' => 'frozen shrimp squid cut bait packs',
            'a' => 'Frozen packs are lot-dated and pulled from freezer inventory for weekend trips.',
        ],
        [
            'q' => 'charter pre order guide boat',
            'a' => 'Guide accounts can set weekly holds with invoices that match dock pickups.',
        ],
        [
            'q' => 'ice cooler fill launch morning',
            'a' => 'Ice bags and cooler fills sync with bait holds so you load once.',
        ],
        [
            'q' => 'hours thibodaux morgan city',
            'a' => 'Shop hours are Mon–Sat 5am–6pm, Sunday mornings in-season. We serve Houma, Thibodaux, Morgan City, and Terrebonne launches.',
        ],
        [
            'q' => 'tackle kit marsh nearshore',
            'a' => 'Coastal kits cover common marsh and nearshore patterns for guests who need a ready setup.',
        ],
        [
            'q' => 'curb pickup text eta',
            'a' => 'Launch pickup holds stage when you text you are 10 minutes out.',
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

        return 'Thanks for reaching Tidewell Bait Co. We stock live and frozen bait for Houma and Terrebonne launches. Ask about holds or hours — or call (337) 555-0187.';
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
                        'content' => 'You are the Tidewell Bait Co assistant for a Houma, LA bait shop. Be concise about live bait, frozen packs, and charter holds. Never invent fishing regulations.',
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
                            ['text' => "You are the Tidewell Bait Co assistant for a Houma, LA bait shop. Be concise about live bait, frozen packs, and charter holds. Never invent fishing regulations.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
