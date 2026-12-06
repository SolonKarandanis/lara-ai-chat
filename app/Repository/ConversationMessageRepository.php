<?php

namespace App\Repository;

use App\Models\Conversation;
use App\Models\ConversationMessage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ConversationMessageRepository
{
    /**
     * @return Builder<ConversationMessage>|ConversationMessage
     */
    public function modelQuery(): Builder|ConversationMessage
    {
        return ConversationMessage::query();
    }

    /**
     * Get the user and assistant messages of a conversation, oldest first.
     *
     * @return Collection<int, ConversationMessage>
     */
    public function findChatHistory(Conversation $conversation): Collection
    {
        return $this->modelQuery()
            ->where('conversation_id', $conversation->id)
            ->whereIn('role', ['user', 'assistant'])
            ->orderBy('created_at')
            ->orderBy('id')
            ->get(['role', 'content']);
    }
}
