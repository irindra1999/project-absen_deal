import './bootstrap';
import { createApp } from 'vue';
import ExampleComponent from './components/ExampleComponent.vue';
import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';
import axios from 'axios';
import Sortable from 'sortablejs';


// Buat aplikasi Vue
const app = createApp({});

// Daftarkan komponen
app.component('example-component', ExampleComponent);

// Mount aplikasi ke elemen dengan id="app"
app.mount('#app');
