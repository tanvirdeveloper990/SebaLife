import { createRouter, createWebHistory } from 'vue-router';
import { store, can } from './store';
import { portal } from './http';

const routes = [
    { path: '/admin/login', name: 'login', component: () => import('./pages/Login.vue'), meta: { guest: true } },
    {
        path: '/admin',
        component: () => import('./components/Layout.vue'),
        children: [
            { path: '', name: 'dashboard', component: () => import('./pages/Dashboard.vue'), meta: { perm: 'dashboard.view' } },
            { path: 'users', name: 'users', component: () => import('./pages/Users.vue'), meta: { perm: 'users.view' } },
            { path: 'roles', name: 'roles', component: () => import('./pages/Roles.vue'), meta: { perm: 'roles.view' } },
            { path: 'banners', name: 'banners', component: () => import('./pages/Banners.vue'), meta: { perm: 'banners.view' } },
            { path: 'faqs', name: 'faqs', component: () => import('./pages/Faqs.vue'), meta: { perm: 'faqs.view' } },
            { path: 'reviews', name: 'reviews', component: () => import('./pages/Reviews.vue'), meta: { perm: 'reviews.view' } },
            { path: 'missions', name: 'missions', component: () => import('./pages/Missions.vue'), meta: { perm: 'missions.view' } },
            { path: 'services', name: 'services', component: () => import('./pages/Services.vue'), meta: { perm: 'services.view' } },
            { path: 'services/create', component: () => import('./pages/ServiceForm.vue'), meta: { perm: 'services.create' } },
            { path: 'services/:id/edit', component: () => import('./pages/ServiceForm.vue'), meta: { perm: 'services.edit' } },
            { path: 'packages', name: 'packages', component: () => import('./pages/Packages.vue'), meta: { perm: 'packages.view' } },
            { path: 'membership', name: 'membership', component: () => import('./pages/Membership.vue'), meta: { perm: 'settings.view|payment-methods.view' } },
            { path: 'employees', name: 'employees', component: () => import('./pages/Employees.vue'), meta: { perm: 'employees.view' } },
            { path: 'customers', name: 'customers', component: () => import('./pages/Customers.vue'), meta: { perm: 'customers.view' } },
            { path: 'wallets', name: 'wallets', component: () => import('./pages/Wallets.vue'), meta: { perm: 'purchases.view|commissions.view|health-points.view' } },
            { path: 'messages', name: 'messages', component: () => import('./pages/Messages.vue'), meta: { perm: 'messages.view' } },
            { path: 'about', name: 'about', component: () => import('./pages/AboutUs.vue'), meta: { perm: 'about.view' } },
            { path: 'settings', name: 'settings', component: () => import('./pages/Settings.vue'), meta: { perm: 'settings.view' } },
            { path: 'profile', name: 'profile', component: () => import('./pages/Profile.vue') },
        ],
    },

    // Employee portal
    { path: '/employee/login', component: () => import('./portal/PortalLogin.vue'), meta: { portal: 'employee', guest: true } },
    {
        path: '/employee',
        component: () => import('./portal/PortalLayout.vue'),
        meta: { portal: 'employee' },
        children: [
            { path: '', name: 'emp-dashboard', component: () => import('./portal/EmployeeDashboard.vue') },
            { path: 'customers', name: 'emp-customers', component: () => import('./portal/EmployeeCustomers.vue') },
            { path: 'wallet', name: 'emp-wallet', component: () => import('./portal/EmployeeWallet.vue') },
            { path: 'profile', name: 'emp-profile', component: () => import('./portal/PortalProfile.vue') },
        ],
    },

    // Customer portal
    { path: '/customer/login', component: () => import('./portal/PortalLogin.vue'), meta: { portal: 'customer', guest: true } },
    {
        path: '/customer',
        component: () => import('./portal/PortalLayout.vue'),
        meta: { portal: 'customer' },
        children: [
            { path: '', name: 'cus-dashboard', component: () => import('./portal/CustomerDashboard.vue') },
            { path: 'purchases', name: 'cus-purchases', component: () => import('./portal/CustomerPurchases.vue') },
            { path: 'health-points', name: 'cus-health-points', component: () => import('./portal/CustomerHealthPoints.vue') },
            { path: 'profile', name: 'cus-profile', component: () => import('./portal/PortalProfile.vue') },
        ],
    },

    { path: '/employee/:pathMatch(.*)*', redirect: '/employee' },
    { path: '/customer/:pathMatch(.*)*', redirect: '/customer' },
    { path: '/admin/:pathMatch(.*)*', redirect: '/admin' },
];

const router = createRouter({ history: createWebHistory(), routes });

router.beforeEach((to) => {
    const area = to.matched.find((r) => r.meta.portal)?.meta.portal;

    if (area) {
        if (to.meta.guest) return portal.user ? { path: `/${area}` } : true;
        return portal.user ? true : { path: `/${area}/login` };
    }

    if (to.meta.guest) return store.user ? { name: 'dashboard' } : true;
    if (!store.user) return { name: 'login' };
    if (to.meta.perm && !can(to.meta.perm)) return to.name === 'profile' ? true : { name: 'profile' };
    return true;
});

export default router;
