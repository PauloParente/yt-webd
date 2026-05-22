import { onMounted, onUnmounted } from 'vue';

export interface KeyboardShortcutHandlers {
    onPaste?: () => void | Promise<void>;
    onSubmit?: () => void;
    onEscape?: () => void;
}

export function useKeyboardShortcuts(handlers: KeyboardShortcutHandlers) {
    function handleKeydown(event: KeyboardEvent) {
        const target = event.target as HTMLElement;
        const isInput =
            target.tagName === 'INPUT' || target.tagName === 'TEXTAREA' || target.isContentEditable;

        if ((event.ctrlKey || event.metaKey) && event.key === 'v' && handlers.onPaste) {
            handlers.onPaste();
            return;
        }

        if (event.key === 'Enter' && handlers.onSubmit) {
            if (!isInput || (target as HTMLInputElement).type === 'text' || (target as HTMLInputElement).type === 'url') {
                event.preventDefault();
                handlers.onSubmit();
            }
            return;
        }

        if (event.key === 'Escape' && handlers.onEscape) {
            handlers.onEscape();
        }
    }

    onMounted(() => window.addEventListener('keydown', handleKeydown));
    onUnmounted(() => window.removeEventListener('keydown', handleKeydown));
}
