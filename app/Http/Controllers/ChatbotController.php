<?php

namespace App\Http\Controllers;

use App\DTO\ChatbotRequestData;
use App\Http\Requests\ChatbotRequest;
use App\Http\Resources\ChatbotReplyResource;
use App\Services\ChatbotService;
use Illuminate\Http\JsonResponse;
use Throwable;

class ChatbotController extends Controller
{
    public function __construct(private readonly ChatbotService $chatbot) {}

    public function guest(ChatbotRequest $request): JsonResponse|ChatbotReplyResource
    {
        return $this->respond($request);
    }

    public function authenticated(ChatbotRequest $request): JsonResponse|ChatbotReplyResource
    {
        return $this->respond($request);
    }

    private function respond(ChatbotRequest $request): JsonResponse|ChatbotReplyResource
    {
        $data = ChatbotRequestData::fromRequest($request);

        try {
            return new ChatbotReplyResource(
                $this->chatbot->reply($data),
            );
        } catch (Throwable) {
            return response()->json([
                'message' => 'The support assistant is temporarily unavailable. Please try again shortly.',
            ], 503);
        }
    }
}
