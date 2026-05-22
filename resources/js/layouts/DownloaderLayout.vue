<script setup lang="ts">
import AppSidebar from '@/components/ui/AppSidebar.vue';
import AppTopBar from '@/components/ui/AppTopBar.vue';
</script>

<template>
    <div class="flex h-screen overflow-hidden bg-surface-container-lowest text-text-main">
        <AppSidebar />

        <main class="relative flex min-w-0 flex-1 flex-col bg-surface">
            <AppTopBar />

            <div class="flex min-h-0 flex-1 flex-col">
                <div class="flex-1 overflow-y-auto p-4 sm:p-6">
                    <div class="mx-auto flex h-full w-full max-w-4xl flex-col">
                        <slot />
                    </div>
                </div>
                <slot name="footer" />
            </div>
        </main>
    </div>
</template>
