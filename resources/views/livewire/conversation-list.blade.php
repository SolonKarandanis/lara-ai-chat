<div class="flex flex-col gap-1">
    <flux:sidebar.item icon="plus" :href="route('chat')" wire:navigate>
        {{ __('New chat') }}
    </flux:sidebar.item>

    @foreach ($conversations as $conversation)
        <flux:sidebar.item
            wire:key="conversation-{{ $conversation->id }}"
            icon="chat-bubble-left"
            :href="route('chat', $conversation->id)"
            :current="$activeId === $conversation->id"
            wire:navigate>
            {{ $conversation->title }}
        </flux:sidebar.item>
    @endforeach
</div>
