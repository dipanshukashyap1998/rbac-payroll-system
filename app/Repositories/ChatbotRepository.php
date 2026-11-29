<?php

namespace App\Repositories;

use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class ChatbotRepository
{
    public function __construct(private readonly HttpFactory $http) {}

    /**
     * @param  array<int, array{role: string, content: string}>  $messages
     */
    public function reply(array $messages): string
    {
        $apiKey = config('services.groq.key');
        $baseUrl = config('services.groq.url', 'https://api.groq.com/openai/v1/chat/completions');
        $model = config('services.groq.model', 'openai/gpt-oss-120b');

        if (empty($apiKey)) {
            throw new RuntimeException('The Groq API key is not configured in services.groq.key.');
        }

        try {
            $response = $this->http
                ->withHeaders([
                    'Authorization' => 'Bearer '.$apiKey,
                    'Content-Type' => 'application/json',
                ])
                ->timeout((int) config('services.groq.timeout', 20))
                ->post($baseUrl, [
                    'model' => $model,
                    'temperature' => 0.2,
                    'max_tokens' => 220,
                    'messages' => $messages,
                ]);

            if ($response->failed()) {
                Log::error('Groq API Error Output', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            }

            $response->throw();

            $content = $response->json('choices.0.message.content');

            if (! is_string($content) || trim($content) === '') {
                throw new RuntimeException('The chatbot provider returned an empty response.');
            }

            return trim($content);
        } catch (\Throwable $exception) {
            $errorDetails = $exception->getMessage();

            if ($exception instanceof RequestException && $exception->response) {
                $errorDetails = $exception->response->body();
            }

            Log::warning('Chatbot provider request failed.', [
                'exception' => $exception::class,
                'response_body' => $errorDetails,
            ]);

            throw new RuntimeException('The chatbot is temporarily unavailable.', 0, $exception);
        }
    }
}
