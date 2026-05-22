<script setup lang="ts">
defineProps<{
    title: string;
    thumbnailUrl: string | null;
    uploader: string | null;
    durationLabel: string;
    format: string;
    quality: string;
    formatDisabled?: boolean;
    qualityDisabled?: boolean;
}>();

const emit = defineEmits<{
    'update:format': [value: string];
    'update:quality': [value: string];
}>();
</script>

<template>
    <div
        class="flex flex-1 flex-col gap-6 rounded-lg border border-border bg-surface-container-low p-6 min-h-[250px]"
    >
        <div class="flex flex-col gap-6 sm:flex-row">
            <img
                v-if="thumbnailUrl"
                :src="thumbnailUrl"
                :alt="title"
                class="h-36 w-64 shrink-0 rounded-lg object-cover"
            />
            <div class="min-w-0 flex-1 space-y-2">
                <h3 class="text-lg font-semibold text-text-main">{{ title }}</h3>
                <p v-if="uploader || durationLabel" class="text-sm text-text-muted">
                    <span v-if="uploader">{{ uploader }}</span>
                    <span v-if="uploader && durationLabel"> · </span>
                    <span v-if="durationLabel">{{ durationLabel }}</span>
                </p>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm text-text-muted">Formato</label>
                <select
                    :value="format"
                    class="w-full rounded-md border border-border bg-surface-container-low px-3 py-2 text-text-main focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
                    :disabled="formatDisabled"
                    @change="emit('update:format', ($event.target as HTMLSelectElement).value)"
                >
                    <option value="mp4">MP4 (vídeo)</option>
                    <option value="mp3">MP3 (áudio)</option>
                </select>
            </div>
            <div>
                <label class="mb-1 block text-sm text-text-muted">Qualidade (MP4)</label>
                <select
                    :value="quality"
                    class="w-full rounded-md border border-border bg-surface-container-low px-3 py-2 text-text-main focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:opacity-50"
                    :disabled="qualityDisabled || format === 'mp3'"
                    @change="emit('update:quality', ($event.target as HTMLSelectElement).value)"
                >
                    <option value="best">Melhor disponível</option>
                    <option value="1080">Até 1080p</option>
                    <option value="720">Até 720p</option>
                    <option value="480">Até 480p</option>
                </select>
            </div>
        </div>
    </div>
</template>
