import axios from 'axios';
window.axios = axios;

import Alpine from 'alpinejs'
import collapse from "@alpinejs/collapse";
window.Alpine = Alpine
Alpine.plugin(collapse);

Alpine.start();

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
