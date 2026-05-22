<script setup lang="ts">
import Icon from '@/components/icons/Icon.vue';
</script>

<template>
    <div
        class="flex min-h-[250px] flex-1 flex-col items-center justify-center rounded-lg border-2 border-dashed border-border bg-surface-container-lowest/50 p-8 text-center"
    >
        <div class="mb-4 rounded-full border border-border bg-surface-container-low p-4">
            <Icon name="link" class="h-8 w-8 text-text-muted" />
        </div>
        <h3 class="mb-2 text-lg font-medium text-text-main">Nenhum vídeo selecionado</h3>
        <p class="max-w-xs text-sm text-text-muted">
            Cole ou arraste um link do YouTube no campo acima.
        </p>
    </div>
</template>
