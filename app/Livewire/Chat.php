<?php

namespace App\Livewire;

use App\Ai\Agents\ChatAssistant;
use App\Models\Conversation;
use Illuminate\Contracts\View\Factory;
use Illuminate\View\View;
use Laravel\Ai\Streaming\Events\TextDelta;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Chat extends Component
{
    public string $input = '';

    public string $question = '';

    public array $messages = [];

    #[Locked]
    public ?string $conversationId = null;

    public function mount(?string $conversationId = null): void
    {
        if (! $conversationId) {
            return;
        }

        // 404 if it isn't this user's conversation
        $conversation = Conversation::query()->where('participant_id', auth()->id())->findOrFail($conversationId);

        $this->conversationId = $conversation->id;
        $this->messages = $conversation->messages()
            ->whereIn('role', ['user', 'assistant'])
            ->orderBy('created_at')
            ->orderBy('id')
            ->get(['role', 'content'])
            ->toArray();
    }

    public function send(): void
    {
        // Ignore a new message while a reply is still pending
        if ($this->question !== '') {
            return;
        }

        $this->validate(['input' => 'required|string|max:400']);

        $this->question = $this->input;
        $this->messages[] = ['role' => 'user', 'content' => $this->question];
        $this->input = '';
        $this->js('$wire.respond()');
    }

    public function respond(): void
    {
        if ($this->question === '') {
            return;
        }

        $agent = new ChatAssistant;
        $this->conversationId ?
            $agent->continue($this->conversationId, as: auth()->user())
            : $agent->forUser(auth()->user());

        $stream = $agent->stream($this->question);
        $answer = '';

        foreach ($stream as $event) {
            if ($event instanceof TextDelta) {
                $answer .= $event->delta;
                $this->stream(content: $event->delta, to: 'answer');
            }
        }

        $this->conversationId = $stream->conversationId;
        $this->messages[] = ['role' => 'assistant', 'content' => $answer];
        $this->question = '';

        $this->js('history.replaceState(history.state, "", '.json_encode(route('chat', $this->conversationId)).')');
        $this->dispatch('conversation-updated', id: $this->conversationId);
    }

    public function render(): Factory|\Illuminate\Contracts\View\View|View
    {
        return view('livewire.chat');
    }
}
