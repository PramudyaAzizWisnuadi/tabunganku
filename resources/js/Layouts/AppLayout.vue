<template>
    <div class="min-h-screen bg-gray-100">
        <!-- Navigation -->
        <nav class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <div class="shrink-0 flex items-center">
                            <Link
                                href="/dashboard"
                                class="text-xl font-bold text-indigo-600"
                            >
                                Tabunganku
                            </Link>
                        </div>
                        <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                            <Link
                                href="/dashboard"
                                class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                                :class="
                                    $page.url === '/dashboard'
                                        ? 'border-indigo-500 text-gray-900'
                                        : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700'
                                "
                            >
                                Dashboard
                            </Link>
                            <Link
                                href="/tabungan"
                                class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                                :class="
                                    $page.url.startsWith('/tabungan')
                                        ? 'border-indigo-500 text-gray-900'
                                        : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700'
                                "
                            >
                                Tabungan
                            </Link>
                        </div>
                    </div>
                    <div class="hidden sm:flex items-center">
                        <span class="text-sm text-gray-700 mr-4">{{
                            $page.props.auth.user?.name
                        }}</span>
                        <button
                            @click="logout"
                            class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-md text-sm font-medium"
                        >
                            Logout
                        </button>
                    </div>
                    <!-- Mobile menu button -->
                    <div class="flex items-center sm:hidden">
                        <button
                            @click="mobileMenuOpen = !mobileMenuOpen"
                            class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500"
                        >
                            <span class="sr-only">Toggle menu</span>
                            <!-- Burger icon -->
                            <svg
                                v-if="!mobileMenuOpen"
                                class="block h-6 w-6"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16"
                                />
                            </svg>
                            <!-- Close icon -->
                            <svg
                                v-else
                                class="block h-6 w-6"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"
                                />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile menu -->
            <div v-show="mobileMenuOpen" class="sm:hidden">
                <div class="pt-2 pb-3 space-y-1">
                    <Link
                        href="/dashboard"
                        @click="mobileMenuOpen = false"
                        class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium"
                        :class="
                            $page.url === '/dashboard'
                                ? 'bg-indigo-50 border-indigo-500 text-indigo-700'
                                : 'border-transparent text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800'
                        "
                    >
                        Dashboard
                    </Link>
                    <Link
                        href="/tabungan"
                        @click="mobileMenuOpen = false"
                        class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium"
                        :class="
                            $page.url.startsWith('/tabungan')
                                ? 'bg-indigo-50 border-indigo-500 text-indigo-700'
                                : 'border-transparent text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800'
                        "
                    >
                        Tabungan
                    </Link>
                </div>
                <div class="pt-4 pb-3 border-t border-gray-200">
                    <div class="flex items-center px-4">
                        <div class="shrink-0">
                            <div
                                class="h-10 w-10 rounded-full bg-indigo-600 flex items-center justify-center"
                            >
                                <span class="text-white font-medium text-sm">
                                    {{
                                        $page.props.auth.user?.name
                                            ?.charAt(0)
                                            .toUpperCase()
                                    }}
                                </span>
                            </div>
                        </div>
                        <div class="ml-3">
                            <div class="text-base font-medium text-gray-800">
                                {{ $page.props.auth.user?.name }}
                            </div>
                            <div class="text-sm font-medium text-gray-500">
                                {{ $page.props.auth.user?.email }}
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 space-y-1">
                        <button
                            @click="logout"
                            class="block w-full text-left px-4 py-2 text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-100"
                        >
                            Logout
                        </button>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main>
            <!-- Flash Messages -->
            <div
                v-if="$page.props.flash.message"
                class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4"
            >
                <div
                    class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg"
                >
                    {{ $page.props.flash.message }}
                </div>
            </div>
            <div
                v-if="$page.props.flash.error"
                class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4"
            >
                <div
                    class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg"
                >
                    {{ $page.props.flash.error }}
                </div>
            </div>

            <div class="py-6">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <slot />
                </div>
            </div>
        </main>
    </div>
</template>

<script setup>
import { Link, router } from "@inertiajs/vue3";
import { ref } from "vue";

const mobileMenuOpen = ref(false);

const logout = () => {
    router.post("/logout");
};
</script>
