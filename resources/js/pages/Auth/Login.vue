<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { onBeforeUnmount, onMounted, ref } from 'vue';

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const showPassword = ref(false);
const year = new Date().getFullYear();

function submit(): void {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
}

// 登入頁使用 UBold 的背景樣式，離開頁面時移除
const bodyClasses = ['authentication-bg', 'authentication-bg-pattern'];
onMounted(() => document.body.classList.add(...bodyClasses));
onBeforeUnmount(() => document.body.classList.remove(...bodyClasses));
</script>

<template>
    <Head title="登入" />

    <div class="account-pages mt-5 mb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="card bg-pattern">
                        <div class="card-body p-4">
                            <div class="text-center w-75 m-auto">
                                <div class="auth-logo">
                                    <span class="logo logo-dark text-center">
                                        <span class="logo-lg">
                                            <img
                                                src="/assets/images/logo-dark.png"
                                                alt="Logo"
                                                height="22"
                                            />
                                        </span>
                                    </span>
                                </div>
                                <p class="text-muted mb-4 mt-3">
                                    請輸入帳號密碼
                                </p>
                                <p class="text-muted mb-4 mt-3">
                                    預設帳號 : test@example.com / password
                                </p>
                            </div>

                            <form novalidate @submit.prevent="submit">
                                <div class="form-group mb-3">
                                    <label for="emailaddress">電子郵件</label>
                                    <input
                                        id="emailaddress"
                                        v-model="form.email"
                                        v-focus
                                        class="form-control"
                                        :class="{
                                            'is-invalid': form.errors.email,
                                        }"
                                        type="email"
                                        name="email"
                                        required
                                        autocomplete="email"
                                        placeholder="請輸入您的電子郵件"
                                    />
                                    <span
                                        v-if="form.errors.email"
                                        class="invalid-feedback"
                                        role="alert"
                                    >
                                        <strong>{{ form.errors.email }}</strong>
                                    </span>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="password">密碼</label>
                                    <div class="input-group input-group-merge">
                                        <input
                                            id="password"
                                            v-model="form.password"
                                            :type="
                                                showPassword
                                                    ? 'text'
                                                    : 'password'
                                            "
                                            name="password"
                                            class="form-control"
                                            :class="{
                                                'is-invalid':
                                                    form.errors.password,
                                            }"
                                            required
                                            autocomplete="current-password"
                                            placeholder="請輸入您的密碼"
                                        />
                                        <div
                                            class="input-group-append cursor-pointer"
                                            :class="{
                                                'show-password': showPassword,
                                            }"
                                            :data-password="showPassword"
                                            @click="
                                                showPassword = !showPassword
                                            "
                                        >
                                            <div class="input-group-text">
                                                <span class="password-eye" />
                                            </div>
                                        </div>
                                    </div>
                                    <span
                                        v-if="form.errors.password"
                                        class="invalid-feedback d-block"
                                        role="alert"
                                    >
                                        <strong>{{
                                            form.errors.password
                                        }}</strong>
                                    </span>
                                </div>

                                <div class="form-group mb-3">
                                    <div class="custom-control custom-checkbox">
                                        <input
                                            id="remember"
                                            v-model="form.remember"
                                            type="checkbox"
                                            class="custom-control-input"
                                        />
                                        <label
                                            class="custom-control-label"
                                            for="remember"
                                        >
                                            記住我
                                        </label>
                                    </div>
                                </div>

                                <div class="form-group mb-0 text-center">
                                    <button
                                        class="btn btn-primary btn-block"
                                        type="submit"
                                        :disabled="form.processing"
                                    >
                                        {{
                                            form.processing ? '登入中…' : '登入'
                                        }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer footer-alt">
        2015 - {{ year }} &copy; UBold theme by
        <a href="https://coderthemes.com/" class="text-white-50">Coderthemes</a>
    </footer>
</template>
