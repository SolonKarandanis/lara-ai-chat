<div class="mx-auto w-full max-w-2xl space-y-4 p-4">
    @foreach ($messages as $message)
        <div wire:key="msg-{{ $loop->index }}">
            <strong>{{ $message['role'] === 'user' ? 'You' : 'AI' }}:</strong>
            <span class="whitespace-pre-wrap">{{ $message['content'] }}</span>
        </div>
    @endforeach

    @if ($question)
        <div wire:key="pending-answer">
            <strong>AI:</strong>
            <span class="whitespace-pre-wrap" wire:stream="answer"></span>
        </div>
    @endif

    <form wire:submit="send" class="flex gap-2">
        <input wire:model="input" class="flex-1 rounded border p-2" placeholder="Ask something...">
        <button type="submit" class="rounded border px-4" wire:loading.attr="disabled">Send</button>
    </form>

    @error('input') <p class="text-red-500">{{ $message }}</p> @enderror
</div>
