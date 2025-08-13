<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import DentalChart3D from '@/Components/DentalChart3D.vue';
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-red-700 dark:text-red-400"
            >
                Dashboard
            </h2>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="overflow-hidden bg-white shadow-sm rounded-lg dark:bg-gray-800">
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-800 dark:text-gray-100 mb-3">3D Dental Chart</h3>
                        <DentalChart3D />
                    </div>
                </div>
                <div class="overflow-hidden bg-white shadow-sm rounded-lg dark:bg-gray-800">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        Quick links and KPIs will appear here.
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
