<template>
    <Head title="Data Tabungan" />
    <AppLayout>
        <div class="space-y-6">
            <!-- Header -->
            <div
                class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4"
            >
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">
                        Data Tabungan
                    </h1>
                    <p class="mt-2 text-sm text-gray-600">
                        Kelola catatan tabungan Anda
                    </p>
                </div>
                <Link
                    href="/tabungan/create"
                    class="inline-flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-lg text-sm font-semibold shadow-lg shadow-indigo-500/50 hover:shadow-xl transition-all"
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
                    Tambah Data
                </Link>
            </div>
            <!-- Filter and Export -->
            <div
                class="bg-white shadow-lg rounded-xl p-5 sm:p-6 border border-gray-100"
            >
                <div class="flex items-center gap-2 mb-4">
                    <svg
                        class="h-5 w-5 text-gray-400"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"
                        />
                    </svg>
                    <h3 class="text-lg font-semibold text-gray-900">
                        Filter & Export
                    </h3>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 sm:gap-4">
                    <div class="flex-1">
                        <label
                            class="block text-sm font-medium text-gray-700 mb-2"
                            >Tanggal Mulai</label
                        >
                        <input
                            v-model="filterForm.start_date"
                            type="date"
                            class="block w-full rounded-lg border-2 border-gray-200 px-4 py-2.5 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all sm:text-sm"
                        />
                    </div>
                    <div class="flex-1">
                        <label
                            class="block text-sm font-medium text-gray-700 mb-2"
                            >Tanggal Akhir</label
                        >
                        <input
                            v-model="filterForm.end_date"
                            type="date"
                            class="block w-full rounded-lg border-2 border-gray-200 px-4 py-2.5 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all sm:text-sm"
                        />
                    </div>
                    <div class="flex flex-col sm:flex-row gap-2 sm:items-end">
                        <button
                            @click="applyFilter"
                            class="inline-flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition-all"
                        >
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
                                    d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"
                                />
                            </svg>
                            Filter
                        </button>
                        <button
                            @click="resetFilter"
                            class="inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2.5 rounded-lg text-sm font-semibold transition-all"
                        >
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
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
                                />
                            </svg>
                            Reset
                        </button>
                        <button
                            @click="exportExcel"
                            class="inline-flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition-all"
                        >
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
                                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                />
                            </svg>
                            Export Excel
                        </button>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div
                class="bg-white shadow-lg overflow-hidden rounded-xl border border-gray-100"
            >
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-linear-to-r from-gray-50 to-gray-100">
                            <tr>
                                <th
                                    scope="col"
                                    class="px-4 sm:px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider"
                                >
                                    <button
                                        @click="sortBy('tanggal')"
                                        class="inline-flex items-center gap-2 hover:text-indigo-600 transition-colors"
                                    >
                                        Tanggal
                                        <svg
                                            v-if="sortColumn === 'tanggal'"
                                            class="h-4 w-4"
                                            :class="
                                                sortDirection === 'asc'
                                                    ? 'rotate-0'
                                                    : 'rotate-180'
                                            "
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M5 15l7-7 7 7"
                                            />
                                        </svg>
                                        <svg
                                            v-else
                                            class="h-4 w-4 text-gray-400"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"
                                            />
                                        </svg>
                                    </button>
                                </th>
                                <th
                                    scope="col"
                                    class="px-4 sm:px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider"
                                >
                                    <button
                                        @click="sortBy('tipe')"
                                        class="inline-flex items-center gap-2 hover:text-indigo-600 transition-colors"
                                    >
                                        Tipe
                                        <svg
                                            v-if="sortColumn === 'tipe'"
                                            class="h-4 w-4"
                                            :class="
                                                sortDirection === 'asc'
                                                    ? 'rotate-0'
                                                    : 'rotate-180'
                                            "
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M5 15l7-7 7 7"
                                            />
                                        </svg>
                                        <svg
                                            v-else
                                            class="h-4 w-4 text-gray-400"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"
                                            />
                                        </svg>
                                    </button>
                                </th>
                                <th
                                    scope="col"
                                    class="px-4 sm:px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider"
                                >
                                    <button
                                        @click="sortBy('jumlah')"
                                        class="inline-flex items-center gap-2 hover:text-indigo-600 transition-colors"
                                    >
                                        Jumlah
                                        <svg
                                            v-if="sortColumn === 'jumlah'"
                                            class="h-4 w-4"
                                            :class="
                                                sortDirection === 'asc'
                                                    ? 'rotate-0'
                                                    : 'rotate-180'
                                            "
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M5 15l7-7 7 7"
                                            />
                                        </svg>
                                        <svg
                                            v-else
                                            class="h-4 w-4 text-gray-400"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"
                                            />
                                        </svg>
                                    </button>
                                </th>
                                <th
                                    scope="col"
                                    class="hidden lg:table-cell px-4 sm:px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider"
                                >
                                    Keterangan
                                </th>
                                <th
                                    scope="col"
                                    class="px-4 sm:px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider"
                                >
                                    Lampiran
                                </th>
                                <th
                                    scope="col"
                                    class="px-4 sm:px-6 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider"
                                >
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-if="tabungan.data.length === 0">
                                <td
                                    colspan="6"
                                    class="px-4 sm:px-6 py-12 text-center"
                                >
                                    <svg
                                        class="mx-auto h-12 w-12 text-gray-400"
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
                                        Belum ada data tabungan
                                    </p>
                                    <p class="mt-1 text-sm text-gray-400">
                                        Mulai dengan menambahkan transaksi
                                        pertama Anda
                                    </p>
                                </td>
                            </tr>
                            <tr
                                v-for="item in tabungan.data"
                                :key="item.id"
                                class="hover:bg-gray-50 transition-colors"
                            >
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <svg
                                            class="h-4 w-4 text-gray-400 hidden sm:block"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                                            />
                                        </svg>
                                        <span
                                            class="text-sm text-gray-900 font-medium"
                                            >{{
                                                formatDate(item.tanggal)
                                            }}</span
                                        >
                                    </div>
                                </td>
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                    <span
                                        :class="
                                            item.tipe === 'masuk'
                                                ? 'bg-green-100 text-green-800 border border-green-200'
                                                : 'bg-red-100 text-red-800 border border-red-200'
                                        "
                                        class="px-3 py-1 inline-flex items-center gap-1.5 text-xs leading-5 font-semibold rounded-full"
                                    >
                                        <svg
                                            class="h-3 w-3"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                v-if="item.tipe === 'masuk'"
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
                                        {{
                                            item.tipe === "masuk"
                                                ? "Masuk"
                                                : "Keluar"
                                        }}
                                    </span>
                                </td>
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="text-sm font-bold"
                                        :class="
                                            item.tipe === 'masuk'
                                                ? 'text-green-600'
                                                : 'text-red-600'
                                        "
                                    >
                                        {{ item.tipe === "masuk" ? "+" : "-" }}
                                        Rp {{ formatNumber(item.jumlah) }}
                                    </span>
                                </td>
                                <td
                                    class="hidden lg:table-cell px-4 sm:px-6 py-4 text-sm text-gray-600"
                                >
                                    <div class="max-w-xs truncate">
                                        {{ item.keterangan || "-" }}
                                    </div>
                                </td>
                                <td
                                    class="px-4 sm:px-6 py-4 whitespace-nowrap text-center"
                                >
                                    <button
                                        v-if="item.lampiran"
                                        @click="showPreview(item.lampiran)"
                                        class="inline-block hover:scale-110 transition-transform group"
                                    >
                                        <img
                                            :src="`/storage/${item.lampiran}`"
                                            alt="Lampiran"
                                            class="h-12 w-12 object-cover rounded-lg border-2 border-gray-200 group-hover:border-indigo-400 transition-colors"
                                        />
                                    </button>
                                    <span v-else class="text-gray-300 text-xs">
                                        <svg
                                            class="h-8 w-8 mx-auto"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                                            />
                                        </svg>
                                    </span>
                                </td>
                                <td
                                    class="px-4 sm:px-6 py-4 whitespace-nowrap text-right text-sm font-medium"
                                >
                                    <div
                                        class="flex items-center justify-end gap-2"
                                    >
                                        <Link
                                            :href="`/tabungan/${item.id}/edit`"
                                            class="inline-flex items-center gap-1 text-indigo-600 hover:text-indigo-900 font-semibold transition-colors"
                                        >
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
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                                                />
                                            </svg>
                                            Edit
                                        </Link>
                                        <button
                                            @click="deleteItem(item.id)"
                                            class="inline-flex items-center gap-1 text-red-600 hover:text-red-900 font-semibold transition-colors"
                                        >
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
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                                                />
                                            </svg>
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div
                    v-if="tabungan.data.length > 0"
                    class="bg-gray-50 px-4 py-4 border-t border-gray-200 sm:px-6"
                >
                    <div
                        class="flex flex-col sm:flex-row items-center justify-between gap-4"
                    >
                        <div class="text-sm text-gray-700 font-medium">
                            Menampilkan
                            <span class="font-bold text-indigo-600">{{
                                tabungan.from
                            }}</span>
                            -
                            <span class="font-bold text-indigo-600">{{
                                tabungan.to
                            }}</span>
                            dari
                            <span class="font-bold text-indigo-600">{{
                                tabungan.total
                            }}</span>
                            data
                        </div>
                        <div class="flex flex-wrap gap-2 justify-center">
                            <Link
                                v-for="link in tabungan.links"
                                :key="link.label"
                                :href="link.url"
                                :class="[
                                    link.active
                                        ? 'bg-indigo-600 text-white border-indigo-600'
                                        : 'bg-white text-gray-700 hover:bg-gray-50 border-gray-300',
                                    !link.url
                                        ? 'opacity-50 cursor-not-allowed'
                                        : 'hover:shadow-md',
                                ]"
                                class="px-3 py-2 border-2 rounded-lg text-sm font-medium transition-all"
                                v-html="link.label"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Image Preview Modal -->
        <div
            v-if="previewModal.show"
            @click="closePreview"
            class="fixed inset-0 bg-black bg-opacity-90 z-50 flex items-center justify-center p-4 backdrop-blur-sm"
        >
            <div class="relative max-w-5xl w-full">
                <button
                    @click="closePreview"
                    class="absolute -top-12 right-0 text-white hover:text-gray-300 transition-colors flex items-center gap-2 bg-white bg-opacity-10 px-4 py-2 rounded-lg backdrop-blur-sm"
                >
                    <span class="text-sm font-medium">Tutup</span>
                    <svg
                        class="h-6 w-6"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"
                        />
                    </svg>
                </button>
                <div class="bg-white rounded-2xl p-2">
                    <img
                        :src="previewModal.image"
                        alt="Preview"
                        class="max-w-full max-h-[80vh] mx-auto rounded-xl shadow-2xl"
                        @click.stop
                    />
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import { Head, Link, router } from "@inertiajs/vue3";
import { ref } from "vue";

const props = defineProps({
    tabungan: Object,
    saldo: Number,
    totalMasuk: Number,
    totalKeluar: Number,
    filters: Object,
});

const filterForm = ref({
    start_date: props.filters?.start_date || "",
    end_date: props.filters?.end_date || "",
});

const sortColumn = ref(props.filters?.sort_by || "");
const sortDirection = ref(props.filters?.sort_direction || "");

const previewModal = ref({
    show: false,
    image: null,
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

const showPreview = (imagePath) => {
    previewModal.value = {
        show: true,
        image: `/storage/${imagePath}`,
    };
};

const closePreview = () => {
    previewModal.value = {
        show: false,
        image: null,
    };
};

const sortBy = (column) => {
    if (sortColumn.value === column) {
        // Toggle direction
        sortDirection.value = sortDirection.value === "asc" ? "desc" : "asc";
    } else {
        sortColumn.value = column;
        sortDirection.value = "asc";
    }

    router.get(
        "/tabungan",
        {
            ...filterForm.value,
            sort_by: sortColumn.value,
            sort_direction: sortDirection.value,
        },
        { preserveState: true },
    );
};

const applyFilter = () => {
    router.get(
        "/tabungan",
        {
            ...filterForm.value,
            sort_by: sortColumn.value,
            sort_direction: sortDirection.value,
        },
        { preserveState: true },
    );
};

const resetFilter = () => {
    filterForm.value = { start_date: "", end_date: "" };
    sortColumn.value = "";
    sortDirection.value = "";
    router.get("/tabungan", {}, { preserveState: true });
};

const exportExcel = () => {
    const params = new URLSearchParams(filterForm.value);
    window.location.href = `/tabungan/export/excel?${params.toString()}`;
};

const deleteItem = (id) => {
    if (confirm("Apakah Anda yakin ingin menghapus data ini?")) {
        router.delete(`/tabungan/${id}`);
    }
};
</script>
