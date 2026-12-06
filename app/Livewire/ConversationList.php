<?php

namespace App\Livewire;

use App\Repository\ConversationRepository;
use Illuminate\Contracts\View\Factory;
use Illuminate\View\View;
use Livewire\Attributes\On;
use Livewire\Component;

class ConversationList extends Component
{
    public ?string $activeId = null;

    protected ConversationRepository $conversationRepository;

    public function boot(ConversationRepository $conversationRepository): void
    {
        $this->conversationRepository = $conversationRepository;
    }

    public function mount(): void
    {
        $this->activeId = request()->route('conversationId');
    }

    #[On('conversation-updated')]
    public function refreshList(string $id): void
    {
        $this->activeId = $id;
    }

    public function rename(string $id, string $title): void
    {
        $title = trim($title);
        if ($title === '') {
            return;
        }

        // 404 if it isn't this user's conversation
        $conversation = $this->conversationRepository->findConversation(auth()->user(), $id);

        $this->conversationRepository->updateConversationTitle($conversation, $title);
    }

    public function render(): Factory|\Illuminate\Contracts\View\View|View
    {
        return view('livewire.conversation-list', [
            'conversations' => $this->conversationRepository
                ->findLatestParticipantConversations(auth()->user()),
        ]);
    }
}
