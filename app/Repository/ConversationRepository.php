<?php

namespace App\Repository;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ConversationRepository
{
    /**
     * @return Builder<Conversation>|Conversation
     */
    public function modelQuery(): Builder|Conversation
    {
        return Conversation::query();
    }

    /**
     * Find a conversation owned by the given participant, or fail with a 404.
     */
    public function findConversation(User $participant, string $conversationId): Conversation
    {
        return $this->modelQuery()
            ->whereMorphedTo('participant', $participant)
            ->findOrFail($conversationId);
    }

    /**
     * @return Collection<int, Conversation>
     */
    public function findLatestParticipantConversations(User $participant): Collection
    {
        return $this->modelQuery()
            ->whereMorphedTo('participant', $participant)
            ->latest('updated_at')
            ->limit(30)
            ->get();
    }

    public function updateConversationTitle(Conversation $conversation, string $title): void
    {
        $conversation->timestamps = false; // keep its place in the list
        $conversation->title = mb_substr($title, 0, 255);
        $conversation->save();
    }

    public function deleteConversation(User $participant, string $conversationId): void
    {
        $conversation = $this->findConversation($participant, $conversationId);
        $conversation->delete();
    }
}
