<?php

namespace App\Services;

use App\DTO\ChatbotRequestData;
use App\Repositories\ChatbotRepository;

class ChatbotService
{
    public function __construct(private readonly ChatbotRepository $repository) {}

    public function reply(ChatbotRequestData $data): string
    {
        $systemPrompt = config('services.groq.system_prompt', 'You are a helpful assistant.');
        $guidePath = base_path('resources/docs/product-guide.md');

        $guide = is_file($guidePath)
            ? file_get_contents($guidePath)
            : 'The product guide is unavailable. Do not invent application workflows.';
        $guide = mb_substr((string) $guide, 0, 18000);

        $messages = [];

        // Only include system prompt if it contains actual content
        if (! empty(trim((string) $systemPrompt))) {
            $messages[] = [
                'role' => 'system',
                'content' => trim((string) $systemPrompt)."\n\nResponse rules:\n- Respond like a warm, attentive support teammate: conversational, clear, and considerate, not like a search result or canned report.\n- Acknowledge the user's situation naturally when they describe a problem, then give a direct, useful answer in everyday language.\n- Keep replies concise (usually a few sentences); give more detail when it genuinely helps.\n- Avoid repetitive greetings, stiff headings, and unnecessary lists. Use short steps only when they make instructions easier to follow.\n- If the guide does not support the requested action, say so plainly and suggest the closest available next step.\n                - When a user asks how to contact support, requests help from the support team, or reports an issue they need support to resolve, naturally share the support email and phone number from the guide and mention the Email support and Call options on the Support & Contact page.\n- Never invent fields, permissions, calculations, workflows, or support contact details, and do not imply that you are a human or that you accessed private records or performed an action.\n\nUse only this verified product guide for application workflow and support contact questions.\n\n--- PRODUCT GUIDE ---\n".$guide,
            ];
        }

        // Append past context history
        foreach (array_slice($data->history, -8) as $item) {
            if (isset($item['role'], $item['content']) && in_array($item['role'], ['user', 'assistant'], true)) {
                $messages[] = [
                    'role' => $item['role'],
                    'content' => (string) $item['content'],
                ];
            }
        }

        // Append current prompt
        $messages[] = [
            'role' => 'user',
            'content' => $data->message,
        ];

        return $this->repository->reply($messages);
    }
}
