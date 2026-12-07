<?php

namespace App\Livewire;

use App\Repository\ConversationRepository;
use Flux\Flux;
use Illuminate\Contracts\View\Factory;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

class ConversationList extends Component
{
    public ?string $activeId = null;

    #[Locked]
    public ?string $deleteId = null;

    public string $deleteTitle = '';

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

    public function confirmDelete(string $id): void
    {
        // 404 if it isn't this user's conversation
        $conversation = $this->conversationRepository->findConversation(auth()->user(), $id);

        $this->deleteId = $conversation->id;
        $this->deleteTitle = $conversation->title;

        Flux::modal('delete-conversation')->show();
    }

    public function deleteConversation(): void
    {
        if (! $this->deleteId) {
            return;
        }
        $id = $this->deleteId;
        $this->conversationRepository->deleteConversation(auth()->user(), $id);
        $this->reset('deleteId', 'deleteTitle');
        Flux::modal('delete-conversation')->close();

        // If the open chat was deleted, go to a fresh one
        if ($this->activeId === $id) {
            $this->redirectRoute('chat', navigate: true);
        }
    }

    public function render(): Factory|\Illuminate\Contracts\View\View|View
    {
        return view('livewire.conversation-list', [
            'conversations' => $this->conversationRepository
                ->findLatestParticipantConversations(auth()->user()),
        ]);
    }
}
