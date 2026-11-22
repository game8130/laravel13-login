<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import BaseModal from '@/components/BaseModal.vue';

defineProps<{
    show: boolean;
}>();

const emit = defineEmits<{
    close: [];
}>();

const form = useForm({
    name: '',
    email: '',
    password: '',
});

function close(): void {
    form.reset();
    form.clearErrors();
    emit('close');
}

function submit(): void {
    form.post('/users', {
        preserveScroll: true,
        onSuccess: () => close(),
        onError: () => form.reset('password'),
    });
}
</script>

<template>
    <BaseModal :show="show" title="新增使用者" @close="close">
        <form novalidate @submit.prevent="submit">
            <div class="form-group">
                <label for="create-name">姓名</label>
                <input
                    id="create-name"
                    v-model="form.name"
                    v-focus
                    type="text"
                    class="form-control"
                    :class="{ 'is-invalid': form.errors.name }"
                    placeholder="請輸入姓名"
                    required
                />
                <span v-if="form.errors.name" class="invalid-feedback">
                    <strong>{{ form.errors.name }}</strong>
                </span>
            </div>
            <div class="form-group">
                <label for="create-email">電子郵件</label>
                <input
                    id="create-email"
                    v-model="form.email"
                    type="email"
                    class="form-control"
                    :class="{ 'is-invalid': form.errors.email }"
                    placeholder="請輸入電子郵件"
                    required
                />
                <span v-if="form.errors.email" class="invalid-feedback">
                    <strong>{{ form.errors.email }}</strong>
                </span>
            </div>
            <div class="form-group">
                <label for="create-password">密碼</label>
                <input
                    id="create-password"
                    v-model="form.password"
                    type="password"
                    class="form-control"
                    :class="{ 'is-invalid': form.errors.password }"
                    placeholder="請輸入密碼（至少 8 碼）"
                    autocomplete="new-password"
                    required
                />
                <span v-if="form.errors.password" class="invalid-feedback">
                    <strong>{{ form.errors.password }}</strong>
                </span>
            </div>
            <div class="text-right">
                <button
                    type="submit"
                    class="btn btn-success"
                    :disabled="form.processing"
                >
                    儲存
                </button>
                <button type="button" class="btn btn-light ml-1" @click="close">
                    取消
                </button>
            </div>
        </form>
    </BaseModal>
</template>
