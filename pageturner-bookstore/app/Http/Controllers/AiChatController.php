<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AiConversation;
use App\Models\AiMessage;
use App\Jobs\ProcessAiMessage;
use Illuminate\Support\Facades\Auth;

class AiChatController extends Controller
{
    public function start(Request $request)
    {
        $request->validate(['title' => 'nullable|string|max:255']);
        $conv = AiConversation::create(['user_id' => Auth::id(), 'title' => $request->title]);
        return response()->json($conv, 201);
    }

    public function send(Request $request, AiConversation $conversation)
    {
        $this->authorize('update', $conversation);
        $data = $request->validate(['content' => 'required|string|max:5000']);

        $msg = AiMessage::create(['conversation_id' => $conversation->id, 'user_id' => Auth::id(), 'role' => 'user', 'content' => $data['content']]);

        // dispatch processing job asynchronously
        ProcessAiMessage::dispatch($msg->id);

        return response()->json(['message' => $msg], 201);
    }

    public function messages(AiConversation $conversation)
    {
        $this->authorize('view', $conversation);
        return response()->json($conversation->messages()->get());
    }
}
