<template>
    <Head title="Dashboard" />
    <AppLayout>
        <div class="space-y-6 sm:space-y-8">
            <!-- Welcome Header -->
            <div
                class="bg-white rounded-xl shadow border border-gray-200 p-6 sm:p-8"
            >
                <div
                    class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4"
                >
                    <div>
                        <p class="text-gray-500 text-sm font-medium mb-1">
                            {{ getGreeting() }}
                        </p>
                        <h1
                            class="text-3xl sm:text-4xl font-bold text-gray-900"
                        >
                            {{ $page.props.auth.user?.name }}
                        </h1>
                        <p class="mt-2 text-gray-600 text-sm">
                            Kelola keuangan Anda dengan mudah dan efisien
                        </p>
                    </div>
                    <Link
                        href="/tabungan/create"
                        class="inline-flex items-center justify-center gap-2 bg-gray-900 hover:bg-gray-800 text-white px-6 py-3 rounded-lg font-semibold shadow hover:shadow-lg transition-all"
                    >
                        <svg
                            class="h-5 w-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6"
                            />
                        </svg>
                        Tambah Transaksi
                    </Link>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6">
                <!-- Saldo Card -->
                <div
                    class="bg-white rounded-xl shadow border border-gray-200 p-6 hover:shadow-md transition-shadow"
                >
                    <div class="flex items-center gap-4">
                        <div class="bg-indigo-100 rounded-lg p-3 shrink-0">
                            <svg
                                class="h-8 w-8 text-indigo-600"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                />
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-500 mb-1">
                                Saldo Terkini
                            </p>
                            <p
                                class="text-2xl font-bold text-gray-900 truncate"
                            >
                                Rp {{ formatNumber(saldo) }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Pemasukan Card -->
                <div
                    class="bg-white rounded-xl shadow border border-gray-200 p-6 hover:shadow-md transition-shadow"
                >
                    <div class="flex items-center gap-4">
                        <div class="bg-green-100 rounded-lg p-3 shrink-0">
                            <svg
                                class="h-8 w-8 text-green-600"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M7 11l5-5m0 0l5 5m-5-5v12"
                                />
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-500 mb-1">
                                Total Pemasukan
                            </p>
                            <p
                                class="text-2xl font-bold text-gray-900 truncate"
                            >
                                Rp {{ formatNumber(totalMasuk) }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Pengeluaran Card -->
                <div
                    class="bg-white rounded-xl shadow border border-gray-200 p-6 hover:shadow-md transition-shadow"
                >
                    <div class="flex items-center gap-4">
                        <div class="bg-red-100 rounded-lg p-3 shrink-0">
                            <svg
                                class="h-8 w-8 text-red-600"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M17 13l-5 5m0 0l-5-5m5 5V6"
                                />
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-500 mb-1">
                                Total Pengeluaran
                            </p>
                            <p
                                class="text-2xl font-bold text-gray-900 truncate"
                            >
                                Rp {{ formatNumber(totalKeluar) }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div
                class="bg-white shadow rounded-xl border border-gray-200 overflow-hidden"
            >
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">
                                Transaksi Terbaru
                            </h3>
                            <p class="text-sm text-gray-500 mt-0.5">
                                5 transaksi terakhir Anda
                            </p>
                        </div>
                        <Link
                            href="/tabungan"
                            class="inline-flex items-center gap-2 text-indigo-600 hover:text-indigo-700 text-sm font-semibold transition-colors"
                        >
                            Lihat Semua
                            <svg
                                class="h-4 w-4"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9 5l7 7-7 7"
                                />
                            </svg>
                        </Link>
                    </div>
                </div>
                <div>
                    <div
                        v-if="recentTransactions.length === 0"
                        class="px-6 py-12 text-center"
                    >
                        <svg
                            class="mx-auto h-12 w-12 text-gray-300"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"
                            />
                        </svg>
                        <p class="mt-4 text-gray-500 font-medium">
                            Belum ada transaksi
                        </p>
                        <p class="mt-1 text-sm text-gray-400">
                            Mulai dengan menambahkan transaksi pertama Anda
                        </p>
                    </div>
                    <ul v-else class="divide-y divide-gray-200">
                        <li
                            v-for="transaction in recentTransactions"
                            :key="transaction.id"
                            class="px-6 py-4 hover:bg-gray-50 transition-colors"
                        >
                            <div class="flex items-center gap-4">
                                <div
                                    :class="
                                        transaction.tipe === 'masuk'
                                            ? 'bg-green-100'
                                            : 'bg-red-100'
                                    "
                                    class="shrink-0 w-10 h-10 rounded-lg flex items-center justify-center"
                                >
                                    <svg
                                        :class="
                                            transaction.tipe === 'masuk'
                                                ? 'text-green-600'
                                                : 'text-red-600'
                                        "
                                        class="h-5 w-5"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            v-if="transaction.tipe === 'masuk'"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M7 11l5-5m0 0l5 5m-5-5v12"
                                        />
                                        <path
                                            v-else
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M17 13l-5 5m0 0l-5-5m5 5V6"
                                        />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p
                                        class="text-sm font-semibold text-gray-900 truncate"
                                    >
                                        {{
                                            transaction.keterangan ||
                                            "Transaksi " +
                                                (transaction.tipe === "masuk"
                                                    ? "Pemasukan"
                                                    : "Pengeluaran")
                                        }}
                                    </p>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        {{ formatDate(transaction.tanggal) }}
                                    </p>
                                </div>
                                <div class="shrink-0 text-right">
                                    <p
                                        :class="
                                            transaction.tipe === 'masuk'
                                                ? 'text-green-600'
                                                : 'text-red-600'
                                        "
                                        class="text-sm font-bold"
                                    >
                                        {{
                                            transaction.tipe === "masuk"
                                                ? "+"
                                                : "-"
                                        }}
                                        Rp
                                        {{ formatNumber(transaction.jumlah) }}
                                    </p>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        {{
                                            transaction.tipe === "masuk"
                                                ? "Pemasukan"
                                                : "Pengeluaran"
                                        }}
                                    </p>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import { Head, Link } from "@inertiajs/vue3";

defineProps({
    saldo: Number,
    totalMasuk: Number,
    totalKeluar: Number,
    recentTransactions: Array,
    monthlyStats: Array,
});

const formatNumber = (number) => {
    return new Intl.NumberFormat("id-ID").format(number);
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString("id-ID", {
        year: "numeric",
        month: "long",
        day: "numeric",
    });
};

const getGreeting = () => {
    const hour = new Date().getHours();
    if (hour < 12) return "Selamat Pagi 👋";
    if (hour < 15) return "Selamat Siang ☀️";
    if (hour < 18) return "Selamat Sore 🌤️";
    return "Selamat Malam 🌙";
};
</script>
