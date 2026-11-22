<script setup lang="ts">
import type { User } from '@/types';

defineProps<{
    user: User;
}>();

const emit = defineEmits<{
    edit: [user: User];
    delete: [user: User];
}>();

const fallbackAvatar = '/assets/images/users/user-1.jpg';

function onAvatarError(event: Event): void {
    const img = event.target as HTMLImageElement;

    if (!img.src.endsWith(fallbackAvatar)) {
        img.src = fallbackAvatar;
    }
}
</script>

<template>
    <div class="col-lg-4">
        <div class="text-center card-box">
            <div class="pt-2 pb-2">
                <img
                    :src="user.avatar"
                    class="rounded-circle img-thumbnail avatar-xl"
                    :alt="user.name"
                    @error="onAvatarError"
                />
                <h4 class="mt-3">
                    <span class="text-dark">{{ user.name }}</span>
                </h4>
                <p class="text-muted">
                    @Founder <span>|</span>
                    <a :href="`mailto:${user.email}`" class="text-pink">
                        {{ user.email }}
                    </a>
                </p>

                <button
                    type="button"
                    class="btn btn-warning btn-sm"
                    @click="emit('edit', user)"
                >
                    編輯
                </button>
                <button
                    type="button"
                    class="btn btn-danger btn-sm ml-1"
                    @click="emit('delete', user)"
                >
                    刪除
                </button>

                <div class="row mt-4">
                    <div class="col-4">
                        <div class="mt-3">
                            <h4>{{ user.post }}</h4>
                            <p class="mb-0 text-muted text-truncate">貼文數</p>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="mt-3">
                            <h4>{{ user.followers }}</h4>
                            <p class="mb-0 text-muted text-truncate">追隨者</p>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="mt-3">
                            <h4>{{ user.followings }}</h4>
                            <p class="mb-0 text-muted text-truncate">追蹤者</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
