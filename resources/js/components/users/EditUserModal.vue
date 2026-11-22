<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { computed, watch } from 'vue';
import BaseModal from '@/components/BaseModal.vue';
import type { User } from '@/types';

const props = defineProps<{
    user: User | null;
}>();

const emit = defineEmits<{
    close: [];
}>();

// 注意：useForm 保留了 `post` 名稱（form.post() 方法），
// 所以表單內以 posts 代替，送出時再透過 transform 轉回後端的 post 欄位。
const form = useForm({
    name: '',
    email: '',
    password: '',
    posts: 0,
    followers: 0,
    followings: 0,
});

// 後端回傳的驗證錯誤 key 是 post，這裡統一轉成表單欄位的 key
const errors = computed<Record<string, string | undefined>>(() => {
    const raw = form.errors as Record<string, string | undefined>;

    return { ...raw, posts: raw.post ?? raw.posts };
});

// 每次開啟編輯時，把選到的使用者資料帶入表單
watch(
    () => props.user,
    (user) => {
        form.clearErrors();

        if (user) {
            form.name = user.name;
            form.email = user.email;
            form.password = '';
            form.posts = user.post;
            form.followers = user.followers;
            form.followings = user.followings;
        }
    },
    { immediate: true },
);

const numberFields = [
    { key: 'posts', label: '貼文數量' },
    { key: 'followers', label: '追隨者' },
    { key: 'followings', label: '追蹤者' },
] as const;

function submit(): void {
    if (!props.user) {
        return;
    }

    form.transform(({ posts, ...data }) => ({ ...data, post: posts })).put(
        `/users/${props.user.id}`,
        {
            preserveScroll: true,
            onSuccess: () => emit('close'),
            onFinish: () => form.reset('password'),
        },
    );
}
</script>

<template>
    <BaseModal :show="user !== null" title="編輯使用者" @close="emit('close')">
        <form novalidate @submit.prevent="submit">
            <div class="form-group">
                <label for="edit-name">姓名</label>
                <input
                    id="edit-name"
                    v-model="form.name"
                    type="text"
                    class="form-control"
                    :class="{ 'is-invalid': form.errors.name }"
                    required
                />
                <span v-if="form.errors.name" class="invalid-feedback">
                    <strong>{{ form.errors.name }}</strong>
                </span>
            </div>
            <div class="form-group">
                <label for="edit-email">電子郵件</label>
                <input
                    id="edit-email"
                    v-model="form.email"
                    type="email"
                    class="form-control"
                    :class="{ 'is-invalid': form.errors.email }"
                    required
                />
                <span v-if="form.errors.email" class="invalid-feedback">
                    <strong>{{ form.errors.email }}</strong>
                </span>
            </div>
            <div class="form-group">
                <label for="edit-password">密碼（留空表示不修改）</label>
                <input
                    id="edit-password"
                    v-model="form.password"
                    type="password"
                    class="form-control"
                    :class="{ 'is-invalid': form.errors.password }"
                    placeholder="留空則保留原密碼"
                    autocomplete="new-password"
                />
                <span v-if="form.errors.password" class="invalid-feedback">
                    <strong>{{ form.errors.password }}</strong>
                </span>
            </div>
            <div
                v-for="field in numberFields"
                :key="field.key"
                class="form-group"
            >
                <label :for="`edit-${field.key}`">{{ field.label }}</label>
                <input
                    :id="`edit-${field.key}`"
                    v-model.number="form[field.key]"
                    type="number"
                    min="0"
                    class="form-control"
                    :class="{ 'is-invalid': errors[field.key] }"
                />
                <span v-if="errors[field.key]" class="invalid-feedback">
                    <strong>{{ errors[field.key] }}</strong>
                </span>
            </div>
            <div class="text-right">
                <button
                    type="submit"
                    class="btn btn-success"
                    :disabled="form.processing"
                >
                    更新
                </button>
                <button
                    type="button"
                    class="btn btn-light ml-1"
                    @click="emit('close')"
                >
                    取消
                </button>
            </div>
        </form>
    </BaseModal>
</template>
