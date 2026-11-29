<?php

namespace App\DTO;

use App\Http\Requests\ChatbotRequest;

readonly class ChatbotRequestData
{
    /**
     * @param  array<int, array{role: string, content: string}>  $history
     */
    public function __construct(
        public string $message,
        public array $history = [],
    ) {}

    public static function fromRequest(ChatbotRequest $request): self
    {
        /** @var array<int, array{role: string, content: string}> $history */
        $history = $request->validated('history', []);

        return new self(
            message: $request->validated('message'),
            history: $history,
        );
    }
}
