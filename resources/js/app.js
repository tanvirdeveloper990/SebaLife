import './bootstrap';
import { createApp } from 'vue';
import axios from 'axios';
import App from './App.vue';
import router from './router';
import { store, loadUser, loadBranding } from './store';
import { area, portal, portalHttp, loadPortalUser } from './http';

// A 401 means the session ended: send the person back to the right login page.
axios.interceptors.response.use(
    (r) => r,
    (e) => {
        if (e.response?.status === 401 && store.user) {
            store.user = null;
            router.push({ name: 'login' });
        }
        return Promise.reject(e);
    },
);

if (area !== 'admin') {
    portalHttp.interceptors.response.use(
        (r) => r,
        (e) => {
            if (e.response?.status === 401 && portal.user) {
                portal.user = null;
                router.push({ path: `/${area}/login` });
            }
            return Promise.reject(e);
        },
    );
}

// Fetch session + branding in parallel, then mount so route guards know who is logged in.
Promise.all([area === 'admin' ? loadUser() : loadPortalUser(), loadBranding()]).then(() => {
    createApp(App).use(router).mount('#app');
});
