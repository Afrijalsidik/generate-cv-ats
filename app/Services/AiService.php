<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class AiService
{
    public static function polishResume(array $form)
    {
        $apiKey = env('OPENAI_API_KEY');
        $model = env('AI_MODEL', 'gpt-4o-mini');

        $system = "You are an assistant that rewrites and polishes resume sections. Output JSON only with keys: summary, experiences (array), educations (array), skills (array). Keep tone professional, achievement-focused, concise.";
        $user = "Raw resume data:\n" . json_encode($form, JSON_PRETTY_PRINT) . "\nReturn polished resume JSON.";

        $resp = Http::withToken($apiKey)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    ['role' => 'system', 'content' => $system],
                    ['role' => 'user', 'content' => $user],
                ],
                'temperature' => 0.2,
                'max_tokens' => 1000,
            ]);

        if (!$resp->successful()) {
            throw new \Exception("AI request failed: " . $resp->body());
        }

        $content = data_get($resp->json(), 'choices.0.message.content', $resp->body());

        // coba decode JSON (AI kita minta JSON). Kalau gagal, kembalikan raw.
        $decoded = json_decode($content, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            return $decoded;
        }

        return ['raw' => $content];
    }

    public static function refineField(array $form, string $path, string $newText, $currentAi = null)
    {
        $apiKey = env('OPENAI_API_KEY');
        $model = env('AI_MODEL', 'gpt-4o-mini');

        $system = "You are an assistant that refines a single resume field. Given the full resume context, refine only the requested field and return JSON {updated_text: '...'}.";

        $user = "Full resume:\n" . json_encode($form, JSON_PRETTY_PRINT) .
            "\nField to refine: {$path}\nUser input/new text: {$newText}\nReturn JSON only: {\"updated_text\":\"...\"}";

        $resp = Http::withToken($apiKey)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    ['role' => 'system', 'content' => $system],
                    ['role' => 'user', 'content' => $user],
                ],
                'temperature' => 0.2,
                'max_tokens' => 400,
            ]);

        if (!$resp->successful()) {
            throw new \Exception("AI request failed: " . $resp->body());
        }

        $content = data_get($resp->json(), 'choices.0.message.content', $resp->body());
        $decoded = json_decode($content, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            return $decoded;
        }

        return ['updated_text' => $newText];
    }
}
