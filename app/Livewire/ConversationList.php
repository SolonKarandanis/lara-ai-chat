<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

class ConversationList extends Component
{
    public ?string $activeId = null;

    public function mount(): void
    {
        $this->activeId = request()->route('conversationId');
    }

    #[On('conversation-updated')]
    public function refreshList(string $id): void
    {
        $this->activeId = $id;
    }

    public function render()
    {
        return view('livewire.conversation-list', [
            'conversations' => auth()->user()->conversations()
                ->latest('updated_at')
                ->limit(30)
                ->get(),
        ]);
    }
}
