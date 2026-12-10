
import _ from 'lodash';
import axios from 'axios';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

// Use the jQuery instance loaded from the CDN in master.blade.php
const $ = window.jQuery;

if (!$) {
    throw new Error('jQuery CDN is not loaded.');
}

window.$ = $;
window.jQuery = $;

window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

const sitePath = document.querySelector('meta[name="site-path"]');

if (sitePath) {
    window.axios.defaults.baseURL = sitePath.content;
}

const token = document.head.querySelector('meta[name="csrf-token"]');

if (token) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
} else {
    console.error('CSRF token not found.');
}

// Bootstrap 4 JavaScript plugins
//import 'bootstrap';
