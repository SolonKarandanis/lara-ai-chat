<div class="flex flex-col gap-1">
    <flux:sidebar.item icon="plus" :href="route('chat')" wire:navigate>
        {{ __('New chat') }}
    </flux:sidebar.item>

    @foreach ($conversations as $conversation)
        <div
            wire:key="conversation-{{ $conversation->id }}"
            x-data="{ menu: false, editing: false, x: 0, y: 0, title: @js($conversation->title) }"
            @click.outside="menu = false"
            @keydown.escape.window="menu = false; editing = false"
        >
            <div x-show="!editing"
                 @contextmenu.prevent="menu = true; x = $event.clientX; y = $event.clientY">
                <flux:sidebar.item
                    icon="chat-bubble-left"
                    :href="route('chat', $conversation->id)"
                    :current="$activeId === $conversation->id"
                    wire:navigate>
                    {{ $conversation->title }}
                </flux:sidebar.item>
            </div>

            <form x-show="editing" x-cloak
                  @submit.prevent="$wire.rename(@js($conversation->id), title); editing = false">
                <input x-ref="input" x-model="title" @blur="editing = false" maxlength="255"
                       class="w-full rounded border px-2 py-1 text-sm">
            </form>

            <div x-show="menu" x-cloak
                 :style="`position: fixed; left: ${x}px; top: ${y}px`"
                 class="z-50 min-w-32 rounded-lg border bg-white p-1 shadow-lg dark:border-zinc-700 dark:bg-zinc-800">
                <button type="button"
                        class="w-full rounded px-3 py-1.5 text-left text-sm hover:bg-zinc-100 dark:hover:bg-zinc-700"
                        @click="menu = false; editing = true; $nextTick(() => $refs.input.select())">
                    {{ __('Rename') }}
                </button>
            </div>
        </div>
    @endforeach
</div>
