import hljs from 'highlight.js/lib/common';
import 'highlight.js/styles/github-dark.css';

function highlight() {
    document
        .querySelectorAll('pre code:not([data-highlighted])')
        .forEach((el) => hljs.highlightElement(el));
}

function addCopyButtons() {
    document.querySelectorAll('.prose pre:not([data-copy])').forEach((pre) => {
        pre.dataset.copy = '1';
        pre.classList.add('group', 'relative');

        const button = document.createElement('button');
        button.type = 'button';
        button.textContent = 'Copy';
        button.className =
            'copy-code absolute right-2 top-2 rounded cursor-pointer bg-zinc-700 px-2 py-1 text-xs text-white opacity-0 transition hover:bg-zinc-600 group-hover:opacity-100';
        pre.appendChild(button);
    });
}

function enhance() {
    highlight();
    addCopyButtons();
}

document.addEventListener('click', async (event) => {
    const button = event.target.closest('.copy-code');
    if (!button) return;

    const code = button.closest('pre').querySelector('code')?.innerText ?? '';

    try {
        await navigator.clipboard.writeText(code);
        button.textContent = 'Copied!';
    } catch {
        button.textContent = 'Failed';
    }

    setTimeout(() => (button.textContent = 'Copy'), 1500);
});

document.addEventListener('DOMContentLoaded', enhance);
document.addEventListener('livewire:navigated', enhance);
document.addEventListener('livewire:init', () => {
    Livewire.hook('commit', ({ succeed }) => {
        succeed(() => queueMicrotask(enhance));
    });
});
