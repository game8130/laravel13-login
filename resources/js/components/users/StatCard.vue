<script setup lang="ts">
defineProps<{
    label: string;
    value: number;
    icon: string;
    color: string;
}>();
</script>

<template>
    <div class="col-lg-6 col-xl-3">
        <div class="card-box bg-pattern">
            <div class="row">
                <div class="col-6">
                    <div class="avatar-md rounded" :class="`bg-${color}`">
                        <i
                            class="avatar-title font-22 text-white"
                            :class="icon"
                        />
                    </div>
                </div>
                <div class="col-6">
                    <div class="text-right">
                        <h3 class="text-dark my-1">
                            {{ value.toLocaleString() }}
                        </h3>
                        <p class="text-muted mb-0 text-truncate">{{ label }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
