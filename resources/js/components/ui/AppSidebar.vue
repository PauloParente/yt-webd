<script setup lang="ts">
import Icon from '@/components/icons/Icon.vue';
import { Link } from '@inertiajs/vue3';

const navItems = [
    { label: 'Downloads', href: '/', icon: 'download' as const, active: true, enabled: true },
    { label: 'Fila', href: '#', icon: 'queue' as const, active: false, enabled: false },
    { label: 'Biblioteca', href: '#', icon: 'library' as const, active: false, enabled: false },
    { label: 'Histórico', href: '#', icon: 'history' as const, active: false, enabled: false },
];
</script>

<template>
    <nav
        aria-label="Sidebar"
        class="hidden w-64 shrink-0 flex-col border-r border-border bg-surface-container-low lg:flex"
    >
        <div class="flex h-16 items-center border-b border-border px-6">
            <div class="flex items-center gap-3">
                <img
                    alt="YT Downloader Logo"
                    class="h-8 w-8 rounded-md bg-surface-container-highest object-contain p-0.5"
                    src="/images/logo.png"
                />
                <div>
                    <h1 class="text-sm font-semibold leading-tight text-text-main">YT Downloader</h1>
                    <span class="text-[10px] font-medium uppercase tracking-wider text-text-muted">
                        Premium V1.0
                    </span>
                </div>
            </div>
        </div>

        <div class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
            <template v-for="item in navItems" :key="item.label">
                <Link
                    v-if="item.enabled"
                    :href="item.href"
                    :aria-current="item.active ? 'page' : undefined"
                    class="flex items-center gap-3 rounded-md px-3 py-2.5 font-medium transition-colors"
                    :class="
                        item.active
                            ? 'bg-surface-container-high text-primary'
                            : 'text-text-muted hover:bg-surface-container hover:text-text-main'
                    "
                >
                    <Icon :name="item.icon" class="h-5 w-5" />
                    {{ item.label }}
                </Link>
                <span
                    v-else
                    class="flex cursor-not-allowed items-center gap-3 rounded-md px-3 py-2.5 text-text-muted/50"
                    :title="'Em breve'"
                >
                    <Icon :name="item.icon" class="h-5 w-5" />
                    {{ item.label }}
                    <span class="ml-auto text-[10px] uppercase tracking-wide">Em breve</span>
                </span>
            </template>
        </div>

        <div class="border-t border-border p-4">
            <span
                class="flex cursor-not-allowed items-center gap-3 rounded-md px-3 py-2.5 text-text-muted/50"
                title="Em breve"
            >
                <Icon name="settings" class="h-5 w-5" />
                Configurações
                <span class="ml-auto text-[10px] uppercase tracking-wide">Em breve</span>
            </span>
        </div>
    </nav>
</template>
