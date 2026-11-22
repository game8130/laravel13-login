<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { PaginationLink } from '@/types';

defineProps<{
    links: PaginationLink[];
}>();

// Laravel 分頁標籤含 HTML 實體（&laquo; / &raquo;），轉成純文字後再顯示
function labelText(label: string): string {
    return label
        .replace('&laquo;', '«')
        .replace('&raquo;', '»')
        .replace(/<[^>]*>/g, '')
        .trim();
}
</script>

<template>
    <nav v-if="links.length > 3" aria-label="分頁">
        <ul class="pagination pagination-rounded justify-content-end mb-3">
            <li
                v-for="(link, index) in links"
                :key="index"
                class="page-item"
                :class="{ active: link.active, disabled: !link.url }"
            >
                <Link
                    v-if="link.url"
                    class="page-link"
                    :href="link.url"
                    preserve-scroll
                >
                    {{ labelText(link.label) }}
                </Link>
                <span v-else class="page-link">{{
                    labelText(link.label)
                }}</span>
            </li>
        </ul>
    </nav>
</template>
