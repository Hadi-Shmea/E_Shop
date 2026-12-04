<script setup>
import { onMounted, ref } from 'vue';
import MetricCard from './MetricCard.vue';
import SalesChart from './SalesChart.vue';
import CustomerGrowth from './CustomerGrowth.vue';
import PopularProducts from './PopularProducts.vue';
import { dashboardApi } from '../../api';

const overview = ref({ revenue: '$81.000', customers: '5.000', transactions: '12.000', products: '5.000' });
const products = ref([
    { id: 1, sku: 'Q21231', name: 'Kanky Kitadakate (Green)', price: '$20.00', sales: '3000', color: 'green' },
    { id: 2, sku: 'Q21231', name: 'Kanky Kitadakate (Green)', price: '$20.00', sales: '2511', color: 'green' },
    { id: 3, sku: 'Q21231', name: 'Kanky Kitadakate (Green)', price: '$20.00', sales: '2112', color: 'green' },
]);

onMounted(async () => {
    try {
        const response = await dashboardApi.overview();
        if (response && typeof response === 'object') overview.value = { ...overview.value, ...response };
    } catch (error) {
        // Static figures keep the designed shell useful while the API is connected.
    }
});
</script>

<template>
    <main class="dashboard-main">
        <div class="dashboard-title-row"><div><h1>Dashboard</h1></div><button class="date-filter">This year <span>⌄</span></button></div>

        <section class="dashboard-grid metrics-grid">
            <article class="sales-target panel"><div class="target-heading"><div><h2>Sales Target</h2><p>In Progress</p></div><button>↗</button></div><strong>$231,042,444</strong><div class="target-total"><span>Sales Target</span><b>$500,000,000</b></div><div class="progress-track"><i></i><b></b></div></article>
            <MetricCard label="Total Revenue" :value="overview.revenue" change="3.4%" featured />
            <MetricCard label="Total Customer" :value="overview.customers" change="1.5%" />
            <MetricCard label="Total Transactions" :value="overview.transactions" change="3.6%" />
            <MetricCard label="Total Product" :value="overview.products" change="1.5%" :positive="false" />
            <article class="discover-card"><span class="discover-lines">╱</span><h2>Increase your</h2><p>Discover the proven methods to Skyrocket Your Sales! Unleash the Potential of Your Business and Achieve Remarkable Growth.</p><button>Learn More ↗</button></article>
        </section>

        <section class="dashboard-grid chart-grid"><SalesChart /><CustomerGrowth /></section>
        <PopularProducts :products="products" />
    </main>
</template>
