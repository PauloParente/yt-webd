<script setup lang="ts">
import Icon from '@/components/icons/Icon.vue';
import { ref } from 'vue';

defineProps<{
    entries: string[];
}>();

const emit = defineEmits<{
    clear: [];
}>();

const expanded = ref(false);

function toggle() {
    expanded.value = !expanded.value;
}
</script>

<template>
    <div class="overflow-hidden rounded-lg border border-border bg-surface-container-low">
        <button
            type="button"
            class="flex w-full items-center justify-between p-4 transition-colors hover:bg-surface-container-high focus:outline-none"
            @click="toggle"
        >
            <div class="flex items-center gap-3">
                <Icon
                    name="chevron"
                    class="h-4 w-4 text-text-muted transition-transform"
                    :class="{ 'rotate-180': expanded }"
                />
                <span class="text-sm font-medium text-text-main">Atividade</span>
            </div>
            <span
                class="rounded-md border border-border bg-surface-container px-2.5 py-1 text-xs font-medium text-text-muted transition-colors hover:text-text-main"
                @click.stop="emit('clear')"
            >
                Limpar
            </span>
        </button>
        <div v-show="expanded" class="px-4 pb-4">
            <div
                class="h-32 overflow-y-auto rounded-md border border-border bg-surface-container-lowest p-3 font-mono text-xs text-text-muted"
            >
                <div v-if="entries.length === 0" class="text-text-muted/50 italic">
                    Aguardando ações…
                </div>
                <div v-for="(entry, index) in entries" :key="index" class="py-0.5">
                    {{ entry }}
                </div>
            </div>
        </div>
    </div>
</template>
