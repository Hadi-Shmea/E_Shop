<script setup>
defineProps({
    userName: { type: String, default: '' },
    userRole: { type: String, default: '' },
});

const emit = defineEmits(['navigate']);

const productLinks = ['Sneakers', 'Jacket', 'T-Shirt', 'Bag'];
const mainLinks = [
    { label: 'Dashboard', icon: '⌂', page: 'dashboard' },
    { label: 'Transaction', icon: '▤', page: 'transactions', count: '441' },
    { label: 'Customers', icon: '♧', page: 'customers' },
    { label: 'Sales Report', icon: '⌁', page: 'sales' },
];

function navigate(page) {
    if (page === 'customers') {
        window.location.assign('/admin/customers');
        return;
    }

    if (page === 'product-create') {
        window.location.assign('/admin/products/create');
        return;
    }

    emit('navigate', page);
}
</script>

<template>
    <aside class="dashboard-sidebar">
        <div class="sidebar-brand">
            <span class="brand-mark"><i></i><b></b></span>
            <strong>Culters</strong>
            <button class="collapse-button" aria-label="Collapse sidebar">◧</button>
        </div>

        <div class="company-switcher">
            <span class="company-mark">K</span>
            <span><small>Company</small><strong>{{ userName }}</strong></span>
        </div>

        <p class="sidebar-label">General</p>
        <nav class="sidebar-nav">
            <button v-for="item in mainLinks" :key="item.label" :class="['sidebar-link', { active: item.page === 'dashboard' }]" @click="navigate(item.page)">
                <span class="nav-icon">{{ item.icon }}</span><span>{{ item.label }}</span><em v-if="item.count">({{ item.count }})</em>
            </button>
        </nav>

        <div class="product-nav">
            <button class="sidebar-link product-parent"><span class="nav-icon">▥</span><span>Product (119)</span><b>⌃</b></button>
            <button v-for="link in productLinks" :key="link" class="product-link" @click="navigate('products')">{{ link }}</button>
            <button class="product-link add-product-nav-link" @click="navigate('product-create')">Add Product</button>
        </div>

        <p class="sidebar-label tools-label">Tools</p>
        <nav class="sidebar-nav tools-nav">
            <button class="sidebar-link"><span class="nav-icon">⚙</span><span>Account &amp; Settings</span></button>
            <button class="sidebar-link"><span class="nav-icon">?</span><span>Help</span></button>
            <button class="sidebar-link dark-mode-link"><span class="nav-icon">☾</span><span>Dark Mode</span><i class="toggle"></i></button>
        </nav>

        <button class="profile-switcher">
            <span class="profile-avatar">GH</span>
            <span><strong>{{ userName }}</strong><small>{{ userRole ? userRole.charAt(0).toUpperCase() + userRole.slice(1) : '' }}</small></span><b>⌄</b>
        </button>
    </aside>
</template>
