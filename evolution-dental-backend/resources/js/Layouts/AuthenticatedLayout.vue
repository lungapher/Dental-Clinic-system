<script setup>
import { ref } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';

const showingSidebar = ref(false);
</script>

<template>
    <div class="min-h-screen bg-gray-100 dark:bg-gray-900 flex">
        <!-- Sidebar -->
        <aside :class="['w-64 bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 flex-shrink-0 transform transition-transform duration-200', showingSidebar ? 'translate-x-0' : '-translate-x-64 sm:translate-x-0']">
            <div class="h-16 flex items-center px-4 border-b border-gray-100 dark:border-gray-700">
                <Link :href="route('dashboard')" class="flex items-center gap-3">
                    <ApplicationLogo class="h-8 w-8" />
                    <span class="font-bold text-red-700 dark:text-red-500">Evolution Dental</span>
                </Link>
            </div>
            <nav class="p-4 space-y-1">
                <Link :href="route('dashboard')" class="block rounded px-3 py-2 text-sm font-medium text-gray-700 hover:bg-red-50 hover:text-red-700 dark:text-gray-200 dark:hover:bg-gray-700">Dashboard</Link>
                <Link :href="route('branches.index')" class="block rounded px-3 py-2 text-sm font-medium text-gray-700 hover:bg-red-50 hover:text-red-700 dark:text-gray-200 dark:hover:bg-gray-700">Branches</Link>
                <Link :href="route('patients.index')" class="block rounded px-3 py-2 text-sm font-medium text-gray-700 hover:bg-red-50 hover:text-red-700 dark:text-gray-200 dark:hover:bg-gray-700">Patients</Link>
                <Link :href="route('procedures.index')" class="block rounded px-3 py-2 text-sm font-medium text-gray-700 hover:bg-red-50 hover:text-red-700 dark:text-gray-200 dark:hover:bg-gray-700">Procedures</Link>
                <Link :href="route('invoices.index')" class="block rounded px-3 py-2 text-sm font-medium text-gray-700 hover:bg-red-50 hover:text-red-700 dark:text-gray-200 dark:hover:bg-gray-700">Invoices</Link>
                <Link :href="route('lab-tests.index')" class="block rounded px-3 py-2 text-sm font-medium text-gray-700 hover:bg-red-50 hover:text-red-700 dark:text-gray-200 dark:hover:bg-gray-700">Lab Tests</Link>
                <Link :href="route('inventory-items.index')" class="block rounded px-3 py-2 text-sm font-medium text-gray-700 hover:bg-red-50 hover:text-red-700 dark:text-gray-200 dark:hover:bg-gray-700">Inventory</Link>
            </nav>
        </aside>
        <!-- Main -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700 flex items-center px-4 gap-3">
                <button class="sm:hidden p-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-300" @click="showingSidebar=!showingSidebar">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
                <slot name="header">
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Welcome</h2>
                </slot>
                <div class="ml-auto flex items-center gap-3">
                    <span class="text-sm text-gray-600 dark:text-gray-300">{{ $page.props.auth.user.name }}</span>
                    <form method="post" :action="route('logout')">
                        <input type="hidden" name="_token" :value="$page.props.csrf_token" />
                        <button class="px-3 py-1.5 rounded bg-red-600 text-white hover:bg-red-700 text-sm">Logout</button>
                    </form>
                </div>
            </header>
            <main class="p-4">
                <slot />
            </main>
        </div>
    </div>
</template>
