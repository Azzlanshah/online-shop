<!-- Mengubah isi/value dari tombol tambah keranjang saat diklik -->
<template>
    <div>
        <button @click="addToCart" :disabled="loading"
            class="w-full bg-white text-black text-center py-2 rounded font-bold text-sm hover:bg-gray-300">
            {{ loading ? 'Menambahkan...' : '+ Keranjang' }}
        </button>
    </div>
</template>

<script>
import { toast } from "vue-toastflow";

// Kumpulan konfigurasi warna pada notifikasi toast
const toastStyles = {
    default: {
        bg: '#262626',
        color: '#f5f5f5',
        titleColor: '#f5f5f5',
        descriptionColor: '#d4d4d4',
        borderColor: '#404040',
        progressBg: '#404040',
        progressBarBg: '#a3a3a3', // Warna yang bergerak
        iconColor: '#a3a3a3',
    },

    success: {
        bg: '#14532d',
        color: '#dcfce7',
        titleColor: '#dcfce7',
        descriptionColor: '#bbf7d0',
        borderColor: '#166534',
        progressBg: '#166534',
        progressBarBg: '#4ade80',
        iconColor: '#4ade80',
    },

    error: {
        bg: '#7f1d1d',
        color: '#fee2e2',
        titleColor: '#fee2e2',
        descriptionColor: '#fecaca',
        borderColor: '#991b1b',
        progressBg: '#991b1b',
        progressBarBg: '#f87171',
        iconColor: '#f87171',
    },

    warning: {
        bg: '#713f12',
        color: '#fef3c7',
        titleColor: '#fef3c7',
        descriptionColor: '#fde68a',
        borderColor: '#854d0e',
        progressBg: '#854d0e',
        progressBarBg: '#facc15',
        iconColor: '#facc15',
    },

    info: {
        bg: '#1e3a8a',
        color: '#dbeafe',
        titleColor: '#dbeafe',
        descriptionColor: '#bfdbfe',
        borderColor: '#1e40af',
        progressBg: '#1e40af',
        progressBarBg: '#60a5fa',
        iconColor: '#60a5fa',
    },
};

export default {
    // Menerima data yang dikirim dari parent ke child
    // Parent: elemen yang menggunakan komponen <add-to-cart>
    // Child:  AddToCart.vue
    props: {
        productId: {
            type: String,
            required: true
        }
    },

    // Menyimpan data milik komponen
    // Perubahan nilainya akan dipantau oleh Vue,
    // sehingga tampilan yang menggunakan data tersebut ikut diperbarui
    data() {
        return {
            loading: false,
        }
    },

    // Tempat menyimpan function-function seperti addToCart()
    methods: {
        async addToCart() {
            this.loading = true;

            try {
                // Mengirim permintaan HTTP POST ke Laravel
                // Route akan meneruskan permintaan ke function addToCart() di ProductController untuk menambahkan produk ke keranjang
                const response = await window.axios.post(
                    `/cart/add/${this.productId}`
                );

                // Membuat event buatan bernama "cart-updated",
                // lalu mengirimkan jumlah item/produk di keranjang ke file views/partials/navbar.blade.php
                window.dispatchEvent(new CustomEvent('cart-updated', {
                    detail: {
                        cartCount: response.data.cart_count
                    }
                }));

                toast.success({
                    title: 'Berhasil!',
                    description: response.data.message,
                    offset: '65px',
                    duration: 2500,
                    maxVisible: 0,
                    swipeToDismiss: true,
                    css: toastStyles.success,
                });

            } catch (error) {
                toast.error({
                    title: 'Gagal',
                    description: 'Gagal menambahkan produk ke keranjang',
                    offset: '65px',
                    duration: 4000,
                    maxVisible: 0,
                    swipeToDismiss: true,
                    css: toastStyles.error,
                });

            } finally {
                this.loading = false;
            }
        }
    }
};
</script>