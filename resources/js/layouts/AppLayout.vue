<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { alertError, alertSuccess } from '@/lib/alert';

defineProps<{
    title: string;
}>();

const page = usePage();
const user = computed(() => page.props.auth.user);
const defaultAvatar = '/assets/images/users/user-1.jpg';
const year = new Date().getFullYear();

// ---- 右上角使用者下拉選單 ----
const dropdownOpen = ref(false);
const dropdownRef = ref<HTMLElement | null>(null);

function onDocumentClick(event: MouseEvent): void {
    if (
        dropdownRef.value &&
        !dropdownRef.value.contains(event.target as Node)
    ) {
        dropdownOpen.value = false;
    }
}

// ---- 側邊選單切換：桌機縮合、手機展開 ----
function toggleSidebar(): void {
    const body = document.body;

    if (window.innerWidth >= 992) {
        body.dataset.sidebarSize =
            body.dataset.sidebarSize === 'condensed' ? 'default' : 'condensed';
    } else {
        body.classList.toggle('sidebar-enable');
    }
}

function closeMobileSidebar(): void {
    document.body.classList.remove('sidebar-enable');
}

function logout(): void {
    router.post('/logout');
}

onMounted(() => document.addEventListener('click', onDocumentClick));
onBeforeUnmount(() => {
    document.removeEventListener('click', onDocumentClick);
    closeMobileSidebar();
});

// ---- 後端 flash 訊息（redirect()->with('success' / 'error')）----
watch(
    () => page.props.flash,
    (flash) => {
        if (flash?.success) {
            alertSuccess(flash.success);
        } else if (flash?.error) {
            alertError(flash.error);
        }
    },
    { immediate: true },
);
</script>

<template>
    <Head :title="title" />

    <div id="wrapper">
        <!-- Topbar -->
        <div class="navbar-custom">
            <div class="container-fluid">
                <ul class="list-unstyled topnav-menu float-right mb-0">
                    <li
                        ref="dropdownRef"
                        class="dropdown notification-list topbar-dropdown"
                        :class="{ show: dropdownOpen }"
                    >
                        <a
                            class="nav-link dropdown-toggle nav-user mr-0 cursor-pointer"
                            role="button"
                            :aria-expanded="dropdownOpen"
                            @click.prevent="dropdownOpen = !dropdownOpen"
                        >
                            <img
                                :src="user?.avatar || defaultAvatar"
                                :alt="user?.name ?? '使用者'"
                                class="rounded-circle"
                            />
                            <span class="pro-user-name ml-1">
                                {{ user?.name ?? '訪客' }}
                                <i class="mdi mdi-chevron-down" />
                            </span>
                        </a>
                        <div
                            class="dropdown-menu dropdown-menu-right profile-dropdown"
                            :class="{ show: dropdownOpen }"
                        >
                            <a
                                href="/logout"
                                class="dropdown-item notify-item"
                                @click.prevent="logout"
                            >
                                <i class="fe-log-out" />
                                <span>登出</span>
                            </a>
                        </div>
                    </li>
                </ul>

                <div class="logo-box">
                    <Link href="/dashboard" class="logo logo-dark text-center">
                        <span class="logo-sm">
                            <img
                                src="/assets/images/logo-sm.png"
                                alt="Logo"
                                height="22"
                            />
                        </span>
                        <span class="logo-lg">
                            <img
                                src="/assets/images/logo-dark.png"
                                alt="Logo"
                                height="20"
                            />
                        </span>
                    </Link>
                    <Link href="/dashboard" class="logo logo-light text-center">
                        <span class="logo-sm">
                            <img
                                src="/assets/images/logo-sm.png"
                                alt="Logo"
                                height="22"
                            />
                        </span>
                        <span class="logo-lg">
                            <img
                                src="/assets/images/logo-light.png"
                                alt="Logo"
                                height="20"
                            />
                        </span>
                    </Link>
                </div>

                <ul class="list-unstyled topnav-menu topnav-menu-left m-0">
                    <li>
                        <button
                            type="button"
                            class="button-menu-mobile"
                            aria-label="切換選單"
                            @click="toggleSidebar"
                        >
                            <i class="fe-menu" />
                        </button>
                    </li>
                </ul>
                <div class="clearfix" />
            </div>
        </div>

        <!-- Left Sidebar -->
        <div class="left-side-menu">
            <div class="h-100">
                <div class="user-box text-center">
                    <img
                        :src="user?.avatar || defaultAvatar"
                        :alt="user?.name ?? '使用者'"
                        class="rounded-circle avatar-md"
                    />
                    <p class="text-dark font-weight-normal h5 mt-2 mb-1">
                        {{ user?.name ?? '訪客' }}
                    </p>
                    <p class="text-muted">管理後台</p>
                </div>
                <div id="sidebar-menu">
                    <ul id="side-menu">
                        <li class="menu-title">功能選單</li>
                        <li class="menuitem-active">
                            <Link
                                href="/dashboard"
                                class="active"
                                @click="closeMobileSidebar"
                            >
                                <i class="fe-users" />
                                <span>使用者管理</span>
                            </Link>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Page content -->
        <div class="content-page">
            <div class="content">
                <div class="container-fluid">
                    <slot />
                </div>
            </div>

            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6">
                            {{ year }} &copy; UBold theme by
                            <a href="https://coderthemes.com/">Coderthemes</a>
                        </div>
                        <div class="col-md-6">
                            <div
                                class="text-md-right footer-links d-none d-sm-block"
                            >
                                <a href="javascript:void(0);">關於我們</a>
                                <a href="javascript:void(0);">幫助</a>
                                <a href="javascript:void(0);">聯絡我們</a>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <div class="rightbar-overlay" @click="closeMobileSidebar" />
</template>
