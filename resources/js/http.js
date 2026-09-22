import axios from 'axios';
import { reactive } from 'vue';

const make = (base) => axios.create({
    baseURL: base,
    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
});

export const employeeHttp = make('/employee/api');
export const customerHttp = make('/customer/api');

/** Which area (admin / employee / customer) the current URL belongs to. */
export const area = location.pathname.startsWith('/employee')
    ? 'employee'
    : location.pathname.startsWith('/customer') ? 'customer' : 'admin';

export const portalHttp = area === 'employee' ? employeeHttp : customerHttp;

/** State for the employee / customer portals (only one is ever active per page load). */
export const portal = reactive({ user: null, ready: false });

export async function loadPortalUser() {
    try {
        portal.user = (await portalHttp.get('me')).data.user;
    } catch (e) {
        portal.user = null;
    }
    portal.ready = true;
}
