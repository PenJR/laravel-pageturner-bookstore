<?php

namespace App\Jobs;

use App\Models\AiMessage;
use App\Services\AIServiceManager;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessAiMessage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 10;
    public int $timeout = 120;

    public function __construct(
        protected int $messageId
    ) {}

    public function handle(AIServiceManager $ai): void
    {
        $message = AiMessage::find($this->messageId);

        if (!$message || $message->processed) {
            return;
        }

        try {
            $message->processed = true;
            $message->save();

            $result = $ai->generate($message->content, [
                'conversation_id' => $message->conversation_id,
            ]);

            AiMessage::create([
                'conversation_id' => $message->conversation_id,
                'role' => 'assistant',
                'content' => $result['text'] ?? 'No response generated.',
                'processed' => true,
                'response_meta' => $result['meta'] ?? null,
            ]);

        } catch (\Throwable $e) {

            // 🔥 CRITICAL: log real error (this is what you were missing)
            \Log::error('AI JOB FAILED', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $message->processed = false;
            $message->save();

            throw $e;
        }
    }
}