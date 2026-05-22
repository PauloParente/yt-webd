<script setup lang="ts">
import Icon from '@/components/icons/Icon.vue';

withDefaults(
    defineProps<{
        statusText: string;
        folderPath?: string;
        showClearUrl?: boolean;
        showDownload?: boolean;
        showOpenFile?: boolean;
        downloadDisabled?: boolean;
        downloadLabel?: string;
        fileUrl?: string | null;
    }>(),
    {
        folderPath: 'storage/app/downloads',
        showClearUrl: true,
        showDownload: true,
        showOpenFile: false,
        downloadDisabled: false,
        downloadLabel: 'Baixar',
    },
);

const emit = defineEmits<{
    clearUrl: [];
    download: [];
}>();
</script>

<template>
    <footer class="relative z-10 flex shrink-0 flex-col gap-3 border-t border-border bg-surface-container-low p-4">
        <div class="flex items-center justify-between px-2 text-xs text-text-muted">
            <span>{{ statusText }}</span>
            <span>Ctrl+V colar · Enter baixar · Esc cancelar ou limpar</span>
        </div>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap items-center gap-2">
                <div
                    class="flex h-9 items-center overflow-hidden rounded-md border border-border bg-surface-container"
                >
                    <span
                        class="flex h-full items-center border-r border-border bg-surface-container-low px-3 text-sm text-text-muted"
                    >
                        Pasta:
                    </span>
                    <span
                        class="max-w-[200px] truncate px-3 text-sm font-medium text-text-main"
                        :title="folderPath"
                    >
                        {{ folderPath }}
                    </span>
                </div>
                <span class="hidden text-xs text-text-muted sm:inline">
                    No navegador, o arquivo é baixado pelo link após concluir.
                </span>
            </div>
            <div class="flex items-center gap-4">
                <button
                    v-if="showClearUrl"
                    type="button"
                    class="flex items-center gap-1 text-sm font-medium text-text-muted transition-colors hover:text-text-main"
                    @click="emit('clearUrl')"
                >
                    <Icon name="x" class="h-4 w-4" />
                    Limpar URL
                </button>
                <a
                    v-if="showOpenFile && fileUrl"
                    :href="fileUrl"
                    class="flex h-9 items-center gap-2 rounded-md border border-border bg-surface-container px-3 text-sm text-text-main transition-colors hover:bg-surface-container-high focus:outline-none focus:ring-2 focus:ring-primary/50"
                >
                    <Icon name="file" class="h-4 w-4 text-text-muted" />
                    Abrir arquivo
                </a>
                <button
                    v-else-if="showOpenFile"
                    type="button"
                    disabled
                    class="flex h-9 cursor-not-allowed items-center gap-2 rounded-md border border-border bg-surface-container px-3 text-sm text-text-muted/50"
                >
                    <Icon name="file" class="h-4 w-4" />
                    Abrir arquivo
                </button>
                <button
                    v-if="showDownload"
                    type="button"
                    class="flex h-9 items-center gap-2 rounded-md bg-primary px-6 font-medium text-white shadow-sm transition-colors hover:bg-primary-hover focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-surface-container-low disabled:cursor-not-allowed disabled:opacity-50"
                    :disabled="downloadDisabled"
                    @click="emit('download')"
                >
                    <Icon name="download" class="h-4 w-4" />
                    {{ downloadLabel }}
                </button>
            </div>
        </div>
    </footer>
</template>
