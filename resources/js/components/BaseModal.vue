<script setup lang="ts">
import { onBeforeUnmount, watch } from 'vue';

const props = defineProps<{
    show: boolean;
    title: string;
}>();

const emit = defineEmits<{
    close: [];
}>();

function onKeydown(event: KeyboardEvent): void {
    if (event.key === 'Escape') {
        emit('close');
    }
}

// 開啟時鎖定背景捲動並監聽 Esc，行為與 Bootstrap Modal 一致
watch(
    () => props.show,
    (show) => {
        document.body.classList.toggle('modal-open', show);

        if (show) {
            window.addEventListener('keydown', onKeydown);
        } else {
            window.removeEventListener('keydown', onKeydown);
        }
    },
    { immediate: true },
);

onBeforeUnmount(() => {
    document.body.classList.remove('modal-open');
    window.removeEventListener('keydown', onKeydown);
});
</script>

<template>
    <Teleport to="body">
        <template v-if="show">
            <div
                class="modal fade show vue-modal"
                tabindex="-1"
                role="dialog"
                aria-modal="true"
                @click.self="emit('close')"
            >
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-light">
                            <h4 class="modal-title">{{ title }}</h4>
                            <button
                                type="button"
                                class="close"
                                aria-label="關閉"
                                @click="emit('close')"
                            >
                                ×
                            </button>
                        </div>
                        <div class="modal-body p-4">
                            <slot />
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-backdrop fade show" />
        </template>
    </Teleport>
</template>
