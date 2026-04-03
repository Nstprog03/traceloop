import { createApp } from "vue";
import App from "./App.vue";
import store from "./store";

import "bootstrap/dist/css/bootstrap.min.css";
import "bootstrap";
import "./scss/main.scss";
import InputWrapper from "./components/InputWrapper.vue";
import AppModal from "./components/AppModal.vue";
import Vue3Toasity from 'vue3-toastify';
import 'vue3-toastify/dist/index.css';

const app = createApp(App).use(store);
    
app.component("InputWrapper", InputWrapper);
app.component("AppModal", AppModal);
app.use(Vue3Toasity, {
    theme: "colored",
    autoClose: 4000,
});

app.mount("#app");
