<?php

namespace App\Policies;

use App\Models\User;
use App\Models\AiConversation;

class AiConversationPolicy
{
    public function view(User $user, AiConversation $conversation)
    {
        return $conversation->user_id === $user->id;
    }

    public function update(User $user, AiConversation $conversation)
    {
        return $conversation->user_id === $user->id;
    }
}
