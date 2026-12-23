import '../css/app.css';

import VueDatePicker from '@vuepic/vue-datepicker';
import '@vuepic/vue-datepicker/dist/main.css';
import axios from 'axios';
import { createApp } from 'vue';
import VueCookies from 'vue-cookies';
import App from './App.vue';
import { initializeTheme } from './composables/useAppearance';
import echo from './echo';
import './lib/utils';
import router from './router';

window.Echo = echo;

axios.defaults.baseURL = import.meta.env.VITE_API_URL || '';
axios.defaults.headers.common['Accept'] = 'application/json';
axios.defaults.headers.common['Content-Type'] = 'application/json';

const token = localStorage.getItem('auth_token');
if (token) {
    axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
}

const app = createApp(App);

app.use(router);
app.use(VueCookies);
app.component('VueDatePicker', VueDatePicker);
app.mount('#app');

// This will set light / dark mode on page load...
initializeTheme();