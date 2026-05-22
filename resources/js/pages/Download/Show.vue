<script setup lang="ts">
import DownloadFooter from '@/components/download/DownloadFooter.vue';
import ActivityPanel from '@/components/ui/ActivityPanel.vue';
import NoticeBanner from '@/components/ui/NoticeBanner.vue';
import DownloaderLayout from '@/layouts/DownloaderLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';

interface DownloadPayload {
    id: number;
    url: string;
    title: string | null;
    thumbnail_url: string | null;
    format: string;
    quality: string;
    status: string;
    progress: number;
    error_message: string | null;
    can_download: boolean;
    file_url: string | null;
}

const props = defineProps<{ download: DownloadPayload }>();

const download = ref({ ...props.download });
const activityLog = ref<string[]>([]);
let pollTimer: ReturnType<typeof setInterval> | null = null;

const statusLabel: Record<string, string> = {
    pending: 'Na fila…',
    processing: 'Baixando…',
    completed: 'Concluído',
    failed: 'Falhou',
};

function log(message: string) {
    const time = new Date().toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    activityLog.value.unshift(`[${time}] ${message}`);
}

const statusText = computed(() => {
    const label = statusLabel[download.value.status] ?? download.value.status;
    if (download.value.status === 'processing') {
        return `${label} ${download.value.progress}%`;
    }
    return label;
});

function poll() {
    if (download.value.status === 'completed' || download.value.status === 'failed') {
        return;
    }
    router.get(
        `/downloads/${download.value.id}/status`,
        {},
        {
            preserveState: true,
            preserveScroll: true,
            only: ['download'],
            onSuccess: (page) => {
                const payload = page.props.download as DownloadPayload;
                download.value = payload;
            },
        },
    );
}

watch(
    () => download.value.status,
    (status, prev) => {
        if (status !== prev) {
            log(`Status: ${statusLabel[status] ?? status}`);
        }
        if (status === 'completed') {
            log('Download concluído. Arquivo disponível para baixar.');
        }
        if (status === 'failed') {
            log(download.value.error_message ?? 'Download falhou.');
        }
    },
);

onMounted(() => {
    log(`Download iniciado: ${download.value.title ?? download.value.url}`);
    if (
        !download.value.status ||
        download.value.status === 'pending' ||
        download.value.status === 'processing'
    ) {
        pollTimer = setInterval(poll, 2000);
    }
});

onUnmounted(() => {
    if (pollTimer) clearInterval(pollTimer);
});

function clearActivity() {
    activityLog.value = [];
}
</script>

<template>
    <Head :title="download.title ?? 'Download'" />

    <DownloaderLayout>
        <div class="flex flex-1 flex-col space-y-6">
            <div>
                <h2 class="mb-1 text-2xl font-bold text-text-main">
                    {{ download.title ?? 'Download em andamento' }}
                </h2>
                <p class="text-sm text-text-muted">
                    {{ statusLabel[download.status] ?? download.status }}
                    · {{ download.format.toUpperCase() }}
                    <span v-if="download.format === 'mp4'"> · {{ download.quality }}</span>
                </p>
            </div>

            <div class="rounded-lg border border-border bg-surface-container-low p-6">
                <div class="mb-4 h-2 overflow-hidden rounded-full bg-surface-container-high">
                    <div
                        class="h-full bg-primary transition-all duration-500"
                        :style="{ width: `${download.progress}%` }"
                    />
                </div>

                <p v-if="download.status === 'processing'" class="text-sm text-text-muted">
                    O download pode levar alguns minutos. Esta página atualiza automaticamente.
                </p>

                <NoticeBanner
                    v-if="download.status === 'failed'"
                    variant="error"
                    :message="download.error_message ?? 'Erro desconhecido.'"
                    :dismissible="false"
                />

                <Link
                    href="/"
                    class="mt-4 inline-block text-sm text-primary-light transition-colors hover:text-text-main"
                >
                    ← Novo download
                </Link>
            </div>

            <ActivityPanel :entries="activityLog" @clear="clearActivity" />
        </div>

        <template #footer>
            <DownloadFooter
                :status-text="statusText"
                :show-clear-url="false"
                :show-download="false"
                :show-open-file="true"
                :file-url="download.can_download ? download.file_url : null"
            />
        </template>
    </DownloaderLayout>
</template>
