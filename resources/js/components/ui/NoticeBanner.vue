<script setup lang="ts">
import Icon from '@/components/icons/Icon.vue';
import { onMounted, ref } from 'vue';

const props = withDefaults(
    defineProps<{
        variant?: 'info' | 'error';
        message: string;
        storageKey?: string;
        dismissible?: boolean;
    }>(),
    {
        variant: 'info',
        storageKey: 'yt-downloader-notice-dismissed',
        dismissible: true,
    },
);

const visible = ref(true);

onMounted(() => {
    if (props.dismissible && props.storageKey?.length && props.variant === 'info') {
        visible.value = localStorage.getItem(props.storageKey) !== '1';
    }
});

function dismiss() {
    visible.value = false;
    if (props.storageKey) {
        localStorage.setItem(props.storageKey, '1');
    }
}
</script>

<template>
    <div
        v-if="visible"
        class="flex items-start justify-between rounded-md border p-3 text-sm"
        :class="
            variant === 'error'
                ? 'border-red-500/40 bg-red-500/10 text-red-300'
                : 'border-primary/20 bg-primary/10 text-primary-light'
        "
    >
        <div class="flex items-center gap-2">
            <Icon name="info" class="h-5 w-5 shrink-0" />
            <p>{{ message }}</p>
        </div>
        <button
            v-if="dismissible"
            type="button"
            class="transition-colors hover:text-white"
            :class="variant === 'error' ? 'text-red-300' : 'text-primary-light'"
            aria-label="Fechar aviso"
            @click="dismiss"
        >
            <Icon name="close" class="h-4 w-4" />
        </button>
    </div>
</template>
