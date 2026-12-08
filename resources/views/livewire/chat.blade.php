<div class="mx-auto w-full max-w-2xl flex-col space-y-4 p-4">
    <div class="flex flex-col gap-3">
        @foreach ($messages as $message)
            @if ($message['role'] === 'user')
                <div class="flex justify-end" wire:key="msg-{{ $loop->index }}">
                    <div class="max-w-[80%] whitespace-pre-wrap rounded-2xl rounded-br-sm
                    bg-blue-600 px-4 py-2 text-white">{{ $message['content'] }}</div>
                </div>
            @else
                <div class="flex justify-start" wire:key="msg-{{ $loop->index }}">
                    <div class="prose prose-zinc min-w-0 max-w-[80%] rounded-2xl
                    rounded-bl-sm bg-zinc-100 px-4 py-2 dark:prose-invert dark:bg-zinc-600">{!! Str::markdown($message['content'], ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>
                </div>
            @endif
        @endforeach

        @if ($question)
            <div wire:key="pending-answer">
                <strong>AI:</strong>
                <span class="whitespace-pre-wrap" wire:stream="answer"></span>
            </div>
        @endif
    </div>
    <form wire:submit="send" class="flex gap-2">
        <input
            id="chat-input"
            wire:model="input"
            wire:loading.attr="disabled"
            @disabled($question !== '')
            autocomplete="off"
            class="flex-1 rounded border p-2 disabled:opacity-50"
            placeholder="{{ $question !== '' ? 'Waiting for a reply...' : 'Ask something...' }}">

        <button
            type="submit"
            wire:loading.attr="disabled"
            @disabled($question !== '')
            class="rounded border px-4 cursor-pointer disabled:opacity-50 disabled:cursor-none">
            Send
        </button>
    </form>

    @error('input') <p class="text-red-500">{{ $message }}</p> @enderror
</div>
