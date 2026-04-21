import { createApp } from 'vue';
import App from './App.vue';
import './style.css'; // <-- relative to src folder
import router from './router';

createApp(App).use(router).mount('#app');