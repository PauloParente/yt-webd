<script setup lang="ts">
defineProps<{
    title?: string;
}>();
</script>

<template>
    <header
        class="flex h-10 shrink-0 items-center justify-between border-b border-border bg-surface-container-low px-4 select-none"
    >
        <div class="text-xs text-text-muted">{{ title ?? 'YouTube Downloader' }}</div>
    </header>
</template>
