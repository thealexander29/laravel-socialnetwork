import axios from 'axios';
import router from "./router";
import App from "./App.vue";

axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

axios.defaults.withCredentials = true;
axios.defaults.withXSRFToken = true;

axios.interceptors.request.use(config => {
    config.headers.Authorization = `Bearer ${localStorage.getItem('x_xsrf_token')}`;
    return config;
});

axios.interceptors.response.use({}, err => {
    if (err.response.status === 401 || err.response.status === 419) {
        localStorage.removeItem('x_xsrf_token');
        router.push({name: 'auth.login'});
    }
    return Promise.reject(err);
});

window.axios = axios;
