<template>
    <Head title="Edit Data Tabungan" />
    <AppLayout>
        <div class="max-w-3xl mx-auto">
            <!-- Header -->
            <div class="mb-6 sm:mb-8">
                <div class="flex items-center gap-2 sm:gap-3 mb-2">
                    <div
                        class="h-10 w-10 sm:h-12 sm:w-12 bg-amber-100 rounded-lg flex items-center justify-center shrink-0"
                    >
                        <svg
                            class="h-5 w-5 sm:h-6 sm:w-6 text-amber-600"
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
                    </div>
                    <div class="min-w-0">
                        <h1
                            class="text-2xl sm:text-3xl font-bold text-gray-900"
                        >
                            Edit Data Tabungan
                        </h1>
                        <p class="mt-1 text-xs sm:text-sm text-gray-600">
                            Perbarui catatan pemasukan atau pengeluaran Anda
                        </p>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <div
                class="bg-white shadow-lg rounded-xl p-5 sm:p-8 border border-gray-100"
            >
                <form @submit.prevent="submit" class="space-y-7">
                    <!-- Tipe Transaksi -->
                    <div>
                        <label
                            class="block text-sm font-semibold text-gray-900 mb-3"
                        >
                            Tipe Transaksi <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label
                                class="relative flex items-center p-3 sm:p-4 border-2 rounded-lg cursor-pointer transition-all"
                                :class="
                                    form.tipe === 'masuk'
                                        ? 'border-green-500 bg-green-50'
                                        : 'border-gray-200 hover:border-green-300'
                                "
                            >
                                <input
                                    type="radio"
                                    v-model="form.tipe"
                                    value="masuk"
                                    class="sr-only"
                                    required
                                />
                                <div
                                    class="flex items-center gap-2 sm:gap-3 flex-1"
                                >
                                    <div
                                        class="h-8 w-8 sm:h-10 sm:w-10 shrink-0 rounded-full flex items-center justify-center"
                                        :class="
                                            form.tipe === 'masuk'
                                                ? 'bg-green-500'
                                                : 'bg-gray-200'
                                        "
                                    >
                                        <svg
                                            class="h-4 w-4 sm:h-5 sm:w-5"
                                            :class="
                                                form.tipe === 'masuk'
                                                    ? 'text-white'
                                                    : 'text-gray-500'
                                            "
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
                                        <div
                                            class="font-semibold text-sm sm:text-base truncate"
                                            :class="
                                                form.tipe === 'masuk'
                                                    ? 'text-green-700'
                                                    : 'text-gray-700'
                                            "
                                        >
                                            Pemasukan
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            Uang masuk
                                        </div>
                                    </div>
                                    <div
                                        v-if="form.tipe === 'masuk'"
                                        class="shrink-0"
                                    >
                                        <svg
                                            class="h-5 w-5 text-green-500"
                                            fill="currentColor"
                                            viewBox="0 0 20 20"
                                        >
                                            <path
                                                fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                clip-rule="evenodd"
                                            />
                                        </svg>
                                    </div>
                                </div>
                            </label>

                            <label
                                class="relative flex items-center p-3 sm:p-4 border-2 rounded-lg cursor-pointer transition-all"
                                :class="
                                    form.tipe === 'keluar'
                                        ? 'border-red-500 bg-red-50'
                                        : 'border-gray-200 hover:border-red-300'
                                "
                            >
                                <input
                                    type="radio"
                                    v-model="form.tipe"
                                    value="keluar"
                                    class="sr-only"
                                    required
                                />
                                <div
                                    class="flex items-center gap-2 sm:gap-3 flex-1"
                                >
                                    <div
                                        class="h-8 w-8 sm:h-10 sm:w-10 shrink-0 rounded-full flex items-center justify-center"
                                        :class="
                                            form.tipe === 'keluar'
                                                ? 'bg-red-500'
                                                : 'bg-gray-200'
                                        "
                                    >
                                        <svg
                                            class="h-4 w-4 sm:h-5 sm:w-5"
                                            :class="
                                                form.tipe === 'keluar'
                                                    ? 'text-white'
                                                    : 'text-gray-500'
                                            "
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
                                        <div
                                            class="font-semibold text-sm sm:text-base truncate"
                                            :class="
                                                form.tipe === 'keluar'
                                                    ? 'text-red-700'
                                                    : 'text-gray-700'
                                            "
                                        >
                                            Pengeluaran
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            Uang keluar
                                        </div>
                                    </div>
                                    <div
                                        v-if="form.tipe === 'keluar'"
                                        class="shrink-0"
                                    >
                                        <svg
                                            class="h-5 w-5 text-red-500"
                                            fill="currentColor"
                                            viewBox="0 0 20 20"
                                        >
                                            <path
                                                fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                clip-rule="evenodd"
                                            />
                                        </svg>
                                    </div>
                                </div>
                            </label>
                        </div>
                        <div
                            v-if="form.errors.tipe"
                            class="mt-2 text-sm text-red-600"
                        >
                            {{ form.errors.tipe }}
                        </div>
                    </div>

                    <!-- Jumlah -->
                    <div>
                        <label
                            for="jumlah"
                            class="block text-sm font-semibold text-gray-900 mb-2"
                        >
                            Jumlah <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div
                                class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none"
                            >
                                <span class="text-gray-500 font-medium"
                                    >Rp</span
                                >
                            </div>
                            <input
                                id="jumlah"
                                v-model="displayJumlah"
                                @input="formatCurrency"
                                @blur="formatCurrency"
                                type="text"
                                required
                                class="block w-full pl-14 pr-4 py-3 text-lg font-semibold border-2 border-gray-200 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all"
                                placeholder="0"
                            />
                        </div>
                        <p class="mt-2 text-sm text-gray-500">
                            Masukkan jumlah tanpa titik atau koma
                        </p>
                        <div
                            v-if="form.errors.jumlah"
                            class="mt-2 text-sm text-red-600"
                        >
                            {{ form.errors.jumlah }}
                        </div>
                    </div>

                    <!-- Tanggal -->
                    <div>
                        <label
                            for="tanggal"
                            class="block text-sm font-semibold text-gray-900 mb-2"
                        >
                            Tanggal <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div
                                class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none"
                            >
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
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                                    />
                                </svg>
                            </div>
                            <input
                                id="tanggal"
                                v-model="form.tanggal"
                                type="date"
                                required
                                class="block w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all"
                            />
                        </div>
                        <div
                            v-if="form.errors.tanggal"
                            class="mt-2 text-sm text-red-600"
                        >
                            {{ form.errors.tanggal }}
                        </div>
                    </div>

                    <!-- Keterangan -->
                    <div>
                        <label
                            for="keterangan"
                            class="block text-sm font-semibold text-gray-900 mb-2"
                        >
                            Keterangan
                            <span class="text-gray-400 font-normal"
                                >(Opsional)</span
                            >
                        </label>
                        <div class="relative">
                            <textarea
                                id="keterangan"
                                v-model="form.keterangan"
                                rows="4"
                                class="block w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all resize-none"
                                placeholder="Contoh: Gaji bulan Januari, Belanja bulanan, dll..."
                            ></textarea>
                        </div>
                        <div
                            v-if="form.errors.keterangan"
                            class="mt-2 text-sm text-red-600"
                        >
                            {{ form.errors.keterangan }}
                        </div>
                    </div>

                    <!-- Lampiran -->
                    <div>
                        <label
                            class="block text-sm font-semibold text-gray-900 mb-2"
                        >
                            Lampiran
                            <span class="text-gray-400 font-normal"
                                >(Opsional)</span
                            >
                        </label>

                        <!-- Existing Image -->
                        <div v-if="existingImage && !previewImage" class="mb-3">
                            <p class="text-sm text-gray-600 mb-2">
                                Lampiran saat ini:
                            </p>
                            <div class="relative inline-block">
                                <img
                                    :src="existingImage"
                                    alt="Lampiran"
                                    class="h-32 w-auto rounded-lg border-2 border-gray-200"
                                />
                                <button
                                    type="button"
                                    @click="removeExistingFile"
                                    class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1.5 hover:bg-red-600 transition-colors shadow-lg"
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
                                            d="M6 18L18 6M6 6l12 12"
                                        />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Image Preview (New Upload) -->
                        <div v-if="previewImage" class="mb-3">
                            <p class="text-sm text-gray-600 mb-2">
                                Pratinjau gambar baru:
                            </p>
                            <div class="relative inline-block">
                                <img
                                    :src="previewImage"
                                    alt="Preview"
                                    class="h-32 w-auto rounded-lg border-2 border-indigo-200"
                                />
                                <button
                                    type="button"
                                    @click="removeFile"
                                    class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1.5 hover:bg-red-600 transition-colors shadow-lg"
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
                                            d="M6 18L18 6M6 6l12 12"
                                        />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Upload Area -->
                        <div
                            v-if="!previewImage && !existingImage"
                            class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition-colors"
                        >
                            <input
                                id="lampiran"
                                type="file"
                                @change="handleFileChange"
                                accept="image/*"
                                class="hidden"
                            />
                            <label for="lampiran" class="cursor-pointer">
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
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                                    />
                                </svg>
                                <p class="mt-2 text-sm text-gray-600">
                                    <span
                                        class="font-semibold text-indigo-600 hover:text-indigo-500"
                                        >Klik untuk upload</span
                                    >
                                    atau drag and drop
                                </p>
                                <p class="mt-1 text-xs text-gray-500">
                                    PNG, JPG, JPEG, GIF hingga 2MB
                                </p>
                            </label>
                        </div>

                        <!-- Change Image Button -->
                        <div v-else class="mt-3">
                            <input
                                id="lampiran-change"
                                type="file"
                                @change="handleFileChange"
                                accept="image/*"
                                class="hidden"
                            />
                            <label
                                for="lampiran-change"
                                class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg cursor-pointer transition-colors text-sm font-medium"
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
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"
                                    />
                                </svg>
                                Ganti Gambar
                            </label>
                        </div>

                        <div
                            v-if="form.errors.lampiran"
                            class="mt-2 text-sm text-red-600"
                        >
                            {{ form.errors.lampiran }}
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 pt-4">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="flex-1 flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 sm:py-3.5 rounded-lg font-semibold shadow-lg shadow-indigo-500/50 hover:shadow-xl transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            <svg
                                v-if="!form.processing"
                                class="h-5 w-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 13l4 4L19 7"
                                />
                            </svg>
                            <svg
                                v-else
                                class="animate-spin h-5 w-5"
                                fill="none"
                                viewBox="0 0 24 24"
                            >
                                <circle
                                    class="opacity-25"
                                    cx="12"
                                    cy="12"
                                    r="10"
                                    stroke="currentColor"
                                    stroke-width="4"
                                ></circle>
                                <path
                                    class="opacity-75"
                                    fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                                ></path>
                            </svg>
                            <span class="text-sm sm:text-base">{{
                                form.processing
                                    ? "Menyimpan..."
                                    : "Perbarui Data"
                            }}</span>
                        </button>
                        <Link
                            href="/tabungan"
                            class="flex items-center justify-center gap-2 bg-white hover:bg-gray-50 text-gray-700 px-6 py-3 sm:py-3.5 rounded-lg font-semibold border-2 border-gray-200 transition-all"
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
                                    d="M6 18L18 6M6 6l12 12"
                                />
                            </svg>
                            <span class="text-sm sm:text-base">Batal</span>
                        </Link>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import { ref, onMounted, computed } from "vue";

const props = defineProps({
    tabungan: Object,
});

const form = useForm({
    tanggal: props.tabungan.tanggal,
    tipe: props.tabungan.tipe,
    jumlah: props.tabungan.jumlah,
    keterangan: props.tabungan.keterangan || "",
    lampiran: null,
    _method: "PUT",
});

const displayJumlah = ref("");
const previewImage = ref(null);
const existingImage = computed(() => {
    if (props.tabungan.lampiran && !previewImage.value) {
        return `/storage/${props.tabungan.lampiran}`;
    }
    return null;
});

// Initialize display value with existing amount
onMounted(() => {
    if (form.jumlah) {
        displayJumlah.value = new Intl.NumberFormat("id-ID").format(
            form.jumlah,
        );
    }
});

const formatCurrency = (event) => {
    let value = event.target.value;

    // Remove non-digit characters
    value = value.replace(/\D/g, "");

    // Update form value (raw number)
    form.jumlah = value;

    // Format for display
    if (value) {
        displayJumlah.value = new Intl.NumberFormat("id-ID").format(value);
    } else {
        displayJumlah.value = "";
    }
};

const handleFileChange = (event) => {
    const file = event.target.files[0];
    if (file) {
        form.lampiran = file;

        // Create preview
        const reader = new FileReader();
        reader.onload = (e) => {
            previewImage.value = e.target.result;
        };
        reader.readAsDataURL(file);
    }
};

const removeFile = () => {
    form.lampiran = null;
    previewImage.value = null;
    // Reset file input
    const fileInput = document.getElementById("lampiran");
    if (fileInput) {
        fileInput.value = "";
    }
    const fileInputChange = document.getElementById("lampiran-change");
    if (fileInputChange) {
        fileInputChange.value = "";
    }
};

const removeExistingFile = () => {
    // Mark for deletion by setting a special value
    form.lampiran = "";
    previewImage.value = null;
};

const submit = () => {
    form.post(`/tabungan/${props.tabungan.id}`, {
        forceFormData: true,
    });
};
</script>
