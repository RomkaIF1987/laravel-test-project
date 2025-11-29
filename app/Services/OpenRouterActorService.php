<?php

namespace App\Services;

use App\Interfaces\AIActorServiceInterface;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use JsonException;
use RuntimeException;

class OpenRouterActorService implements AIActorServiceInterface
{
    protected string $apiKey;
    protected string $model;

    public function __construct()
    {
        $this->apiKey = config('services.openrouter.key');
        $this->model = config('services.openrouter.model', 'openai/gpt-oss-20b:free');
    }

    /**
     * Send a description to OpenRouter API and extract actor fields
     * @throws JsonException
     */
    public function extractData(string $description): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->apiKey}",
                'Content-Type' => 'application/json',
            ])->post('https://openrouter.ai/api/v1/chat/completions', [
                'model' => $this->model,
                'messages' => [
                    ['role' => 'system', 'content' => $this->getPromptMessage()],
                    ['role' => 'user', 'content' => $description],
                ],
            ]);

        } catch (ConnectionException $e) {
            throw new RuntimeException('OpenRouter API error: ' . $e->getMessage());
        }

        if (!$response->successful()) {
            throw new RuntimeException('OpenRouter API error: ' . $response->body());
        }

        $data = $response->json('choices.0.message.content');

        if (preg_match('/```(?:json)?\s*(.*?)```/s', $data, $m)) {
            $clean = trim($m[1]);
        } else {
            $clean = trim($data);
        }

        $parsed = json_decode($clean, true, 512, JSON_THROW_ON_ERROR);

        if (!$parsed) {
            throw new RuntimeException('Invalid JSON returned from OpenRouter.');
        }

        if (empty($parsed['first_name']) || empty($parsed['last_name']) || empty($parsed['address'])) {
            throw new RuntimeException('Please add first name, last name, and address to your description.');
        }

        return $parsed;
    }

    /**
     * @return string
     */
    public function getPromptMessage(): string
    {
        return "Extract first_name, last_name, address, height, weight, gender, age from this description. Respond ONLY in JSON.";
    }
}
