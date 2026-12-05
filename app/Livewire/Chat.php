<?php

namespace App\Livewire;

use App\Ai\Agents\ChatAssistant;
use Laravel\Ai\Streaming\Events\TextDelta;
use Livewire\Component;

class Chat extends Component
{
    public string $input = '';

    public string $question = '';

    public array $messages = [];

    public ?string $conversationId = null;

    public function send(): void
    {
        $this->validate(['input' => 'required|string|max:400']);

        $this->question = $this->input;
        $this->messages[] = ['role' => 'user', 'content' => $this->question];
        $this->input = '';
        $this->js('$wire.respond()');
    }

    public function respond(): void
    {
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
    }

    public function render()
    {
        return view('livewire.chat');
    }
}
