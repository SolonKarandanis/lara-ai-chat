<?php

namespace App\Livewire;

use App\Models\Conversation;
use Illuminate\Contracts\View\Factory;
use Illuminate\View\View;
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

    public function rename(string $id,string $title):void{
        $title=trim($title);
        if($title === ''){
            return;
        }

        // 404 if it isn't this user's conversation
        $conversation = Conversation::query()->where('participant_id', auth()->id())->findOrFail($id);

        $conversation->timestamps = false; // keep its place in the list
        $conversation->title = mb_substr($title, 0, 255);
        $conversation->save();
    }

    public function render(): Factory|\Illuminate\Contracts\View\View|View
    {
        return view('livewire.conversation-list', [
            'conversations' => auth()->user()->conversations()
                ->latest('updated_at')
                ->limit(30)
                ->get(),
        ]);
    }
}
