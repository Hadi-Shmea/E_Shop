<script setup>
import { ref } from 'vue';
import DashboardPage from './components/dashboard/DashboardPage.vue';
import CustomersPage from './components/dashboard/CustomersPage.vue';
import AddProductPage from './components/dashboard/AddProductPage.vue';
import Sidebar from './components/dashboard/Sidebar.vue';
import Topbar from './components/dashboard/Topbar.vue';

const props = defineProps({
    page: { type: String, default: 'admin-dashboard' },
    userName: { type: String, default: '' },
    userRole: { type: String, default: '' },
});
const currentPage = ref(
    props.page === 'admin-customers'
        ? 'customers'
        : props.page === 'admin-product-create'
            ? 'product-create'
            : 'dashboard',
);

function navigate(page) {
    currentPage.value = page;
}
</script>

<template>
    <div class="dashboard-app">
        <Sidebar :user-name="props.userName" :user-role="props.userRole" @navigate="navigate" />
        <div class="dashboard-content">
            <Topbar :user-name="props.userName" :user-role="props.userRole" />
            <CustomersPage v-if="currentPage === 'customers'" />
            <AddProductPage v-else-if="currentPage === 'product-create'" />
            <DashboardPage v-else />
        </div>
    </div>
</template>
