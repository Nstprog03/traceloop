import { createApp } from "vue";
import App from "./App.vue";
import store from "./store";

import "bootstrap/dist/css/bootstrap.min.css";
import "bootstrap";
import "./scss/main.scss";
import InputWrapper from "@/components/InputWrapper.vue";
import AppModal from "@/components/AppModal.vue";

const app = createApp(App).use(store);

app.component("InputWrapper", InputWrapper);
app.component("AppModal", AppModal);

app.mount("#app");
