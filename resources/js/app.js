require('./bootstrap');

// Import Vue
import { createApp } from "vue";
// Import Toast (notifikasi)
import { createToastflow, ToastContainer } from "vue-toastflow";
// Import Komponen Vue
import AddToCart from "./components/AddToCart.vue";


const appElement = document.getElementById("app");

if (appElement) {
    const app = createApp({});

    app.use(
        createToastflow({
            position: "top-right",
        }),
    );

    // Mendaftarkan komponen agar bisa digunakan pada file-file di folder views
    app.component("add-to-cart", AddToCart);
    app.component("toast-container", ToastContainer);

    // menghubungkan vue dengan bagian html (yang memiliki id="app") agar vue bisa mengatur isi dalamnya
    app.mount("#app");
}
