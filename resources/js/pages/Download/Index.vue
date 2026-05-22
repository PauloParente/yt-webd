<script setup lang="ts">
import DownloadFooter from '@/components/download/DownloadFooter.vue';
import Icon from '@/components/icons/Icon.vue';
import ActivityPanel from '@/components/ui/ActivityPanel.vue';
import NoticeBanner from '@/components/ui/NoticeBanner.vue';
import PreviewCard from '@/components/ui/PreviewCard.vue';
import PreviewEmptyState from '@/components/ui/PreviewEmptyState.vue';
import { useKeyboardShortcuts } from '@/composables/useKeyboardShortcuts';
import DownloaderLayout from '@/layouts/DownloaderLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

interface PreviewData {
    url: string;
    video_id: string | null;
    title: string;
    thumbnail_url: string | null;
    duration: number | null;
    uploader: string | null;
}

const props = defineProps<{
    preview?: PreviewData;
    flash?: { error?: string };
}>();

const previewForm = useForm({ url: props.preview?.url ?? '' });
const downloadForm = useForm({
    url: props.preview?.url ?? '',
    video_id: props.preview?.video_id ?? '',
    title: props.preview?.title ?? '',
    thumbnail_url: props.preview?.thumbnail_url ?? '',
    format: 'mp4',
    quality: 'best',
});

const activityLog = ref<string[]>([]);

const hasPreview = computed(() => Boolean(props.preview?.title));

const statusText = computed(() => {
    if (previewForm.processing) return 'Analisando link…';
    if (downloadForm.processing) return 'Iniciando download…';
    if (props.flash?.error) return 'Erro ao processar o link.';
    if (hasPreview.value) return 'Pronto para baixar.';
    return 'Pronto para baixar.';
});

function log(message: string) {
    const time = new Date().toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    activityLog.value.unshift(`[${time}] ${message}`);
}

watch(
    () => props.preview,
    (preview) => {
        if (!preview) return;
        downloadForm.url = preview.url;
        downloadForm.video_id = preview.video_id ?? '';
        downloadForm.title = preview.title ?? '';
        downloadForm.thumbnail_url = preview.thumbnail_url ?? '';
        log(`Preview carregado: ${preview.title}`);
    },
    { immediate: true },
);

watch(
    () => props.flash?.error,
    (error) => {
        if (error) log(`Erro: ${error}`);
    },
    { immediate: true },
);

function analyze() {
    if (!previewForm.url.trim()) {
        log('Informe uma URL do YouTube.');
        return;
    }
    log('Analisando URL…');
    previewForm.post('/downloads/preview', { preserveScroll: true });
}

function startDownload() {
    if (!hasPreview.value) return;
    log(`Iniciando download (${downloadForm.format.toUpperCase()}, ${downloadForm.quality})…`);
    downloadForm.post('/downloads');
}

async function pasteFromClipboard() {
    try {
        const text = await navigator.clipboard.readText();
        if (text.trim()) {
            previewForm.url = text.trim();
            log('URL colada da área de transferência.');
        }
    } catch {
        log('Não foi possível colar — use Ctrl+V ou cole manualmente.');
    }
}

function clearUrl() {
    previewForm.url = '';
    router.get('/', {}, { preserveState: false });
    log('URL e preview limpos.');
}

function clearActivity() {
    activityLog.value = [];
}

function formatDuration(seconds: number | null): string {
    if (!seconds) return '';
    const m = Math.floor(seconds / 60);
    const s = Math.floor(seconds % 60);
    return `${m}:${s.toString().padStart(2, '0')}`;
}

useKeyboardShortcuts({
    onPaste: pasteFromClipboard,
    onSubmit: () => {
        if (hasPreview.value && !downloadForm.processing && !previewForm.processing) {
            startDownload();
        } else if (!previewForm.processing) {
            analyze();
        }
    },
    onEscape: clearUrl,
});
</script>

<template>
    <Head title="Downloads" />

    <DownloaderLayout>
        <div class="flex flex-1 flex-col space-y-6">
            <NoticeBanner
                message="FFmpeg e yt-dlp do sistema (Homebrew). Downloads são salvos em storage/app/downloads."
            />

            <NoticeBanner
                v-if="flash?.error"
                variant="error"
                :message="flash.error"
                :dismissible="true"
                :storage-key="undefined"
            />

            <div>
                <h2 class="mb-1 text-2xl font-bold text-text-main">Downloads</h2>
                <p class="text-sm text-text-muted">
                    Cole um link, visualize o preview e inicie o download.
                </p>
            </div>

            <div class="flex gap-2">
                <input
                    v-model="previewForm.url"
                    type="url"
                    placeholder="Cole ou arraste um link do YouTube"
                    class="w-full rounded-md border border-border bg-surface-container-low px-4 py-3 text-text-main shadow-sm transition-all placeholder:text-text-muted/60 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
                    @keydown.enter.prevent="analyze"
                />
                <button
                    type="button"
                    class="flex items-center gap-2 rounded-md border border-border bg-surface-container px-4 py-2 text-sm font-medium text-text-main transition-colors hover:border-surface-container-highest hover:bg-surface-container-high focus:outline-none focus:ring-2 focus:ring-primary/50"
                    @click="pasteFromClipboard"
                >
                    <Icon name="clipboard" class="h-4 w-4 text-text-muted" />
                    Colar
                </button>
                <button
                    type="button"
                    disabled
                    title="Em breve"
                    class="flex cursor-not-allowed items-center gap-2 rounded-md border border-border bg-surface-container px-4 py-2 text-sm font-medium text-text-muted/50"
                >
                    <Icon name="plus" class="h-4 w-4" />
                    Fila
                </button>
            </div>

            <PreviewCard
                v-if="hasPreview && preview"
                :title="preview.title"
                :thumbnail-url="preview.thumbnail_url"
                :uploader="preview.uploader"
                :duration-label="formatDuration(preview.duration)"
                :format="downloadForm.format"
                :quality="downloadForm.quality"
                :format-disabled="downloadForm.processing"
                :quality-disabled="downloadForm.processing"
                @update:format="downloadForm.format = $event"
                @update:quality="downloadForm.quality = $event"
            />
            <PreviewEmptyState v-else />

            <ActivityPanel :entries="activityLog" @clear="clearActivity" />
        </div>

        <template #footer>
            <DownloadFooter
                :status-text="statusText"
                :download-disabled="!hasPreview || downloadForm.processing || previewForm.processing"
                :download-label="downloadForm.processing ? 'Iniciando…' : 'Baixar'"
                @clear-url="clearUrl"
                @download="startDownload"
            />
        </template>
    </DownloaderLayout>
</template>
