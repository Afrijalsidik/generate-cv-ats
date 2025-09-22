<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiService
{
    protected $apiKey;
    protected $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent';


    public function __construct()
    {
        $this->apiKey = env('GEMINI_API_KEY');
    }

    public function generateResume($userData)
    {
        $prompt = "
        Kamu adalah pembuat resume profesional.
        Buatkan CV dalam format JSON valid dengan struktur:

        {
          \"header\": {
            \"name\": \"...\",
            \"email\": \"...\",
            \"phone\": \"...\"
          },
          \"summary\": \"...\",
          \"experience\": [
            {\"company\": \"...\", \"role\": \"...\", \"description\": \"...\"}
          ],
          \"education\": [
            {\"school\": \"...\", \"degree\": \"...\", \"year\": \"...\"}
          ],
          \"skills\": [\"...\", \"...\"]
        }

        Jangan beri penjelasan tambahan, hanya JSON valid.

        Data user:
        Nama: {$userData['name']}
        Email: {$userData['email']}
        Telepon: {$userData['phone']}
        Ringkasan: {$userData['summary']}
        ";

        $response = Http::post($this->baseUrl . "?key={$this->apiKey}", [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ]
        ]);

        if ($response->failed()) {
            return null;
        }

        return $response->json()['candidates'][0]['content']['parts'][0]['text'] ?? null;
    }
}
