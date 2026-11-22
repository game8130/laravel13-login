<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import Pagination from '@/components/Pagination.vue';
import CreateUserModal from '@/components/users/CreateUserModal.vue';
import EditUserModal from '@/components/users/EditUserModal.vue';
import StatCard from '@/components/users/StatCard.vue';
import UserCard from '@/components/users/UserCard.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { confirmDanger } from '@/lib/alert';
import type { Paginated, User, UserTotals } from '@/types';

const props = defineProps<{
    users: Paginated<User>;
    totals: UserTotals;
    filters: { search: string };
}>();

// ---- 搜尋 ----
const search = ref(props.filters.search);

function submitSearch(): void {
    router.get('/dashboard', search.value ? { search: search.value } : {}, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
}

// ---- 新增 / 編輯 ----
const showCreate = ref(false);
const editingUser = ref<User | null>(null);

// ---- 刪除 ----
async function deleteUser(user: User): Promise<void> {
    const confirmed = await confirmDanger(
        '確定要刪除嗎？',
        `即將刪除使用者「${user.name}」，此操作無法復原。`,
    );

    if (confirmed) {
        router.delete(`/users/${user.id}`, { preserveScroll: true });
    }
}
</script>

<template>
    <AppLayout title="使用者管理">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item">
                                <Link href="/dashboard">首頁</Link>
                            </li>
                            <li class="breadcrumb-item active">使用者</li>
                        </ol>
                    </div>
                    <h4 class="page-title">使用者管理</h4>
                </div>
            </div>
        </div>

        <!-- 搜尋列 / 新增按鈕 -->
        <div class="card-box mb-3">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <form class="form-inline" @submit.prevent="submitSearch">
                        <div class="form-group">
                            <label for="search" class="sr-only"
                                >搜尋使用者</label
                            >
                            <input
                                id="search"
                                v-model="search"
                                type="search"
                                class="form-control"
                                name="search"
                                placeholder="搜尋姓名或電子郵件"
                            />
                        </div>
                        <button type="submit" class="btn btn-primary ml-2">
                            搜尋
                        </button>
                    </form>
                </div>
                <div class="col-lg-4 text-lg-right mt-3 mt-lg-0">
                    <button
                        type="button"
                        class="btn btn-secondary"
                        @click="showCreate = true"
                    >
                        <i class="mdi mdi-plus-circle mr-1" />新增使用者
                    </button>
                </div>
            </div>
        </div>

        <!-- 統計卡片 -->
        <div class="row">
            <StatCard
                label="總使用者"
                :value="totals.users"
                icon="fe-users"
                color="blue"
            />
            <StatCard
                label="總貼文數"
                :value="totals.post"
                icon="fe-align-justify"
                color="success"
            />
            <StatCard
                label="總追隨者"
                :value="totals.followers"
                icon="fe-heart-on"
                color="danger"
            />
            <StatCard
                label="總追蹤者"
                :value="totals.followings"
                icon="fe-star-on"
                color="warning"
            />
        </div>

        <!-- 使用者列表 -->
        <div class="row">
            <UserCard
                v-for="user in users.data"
                :key="user.id"
                :user="user"
                @edit="editingUser = $event"
                @delete="deleteUser"
            />
            <div v-if="users.data.length === 0" class="col-12">
                <div class="alert alert-info">目前沒有使用者資料。</div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <Pagination :links="users.links" />
            </div>
        </div>

        <CreateUserModal :show="showCreate" @close="showCreate = false" />
        <EditUserModal :user="editingUser" @close="editingUser = null" />
    </AppLayout>
</template>
