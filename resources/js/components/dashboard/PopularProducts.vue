<script setup>
defineProps({ products: { type: Array, required: true } });
</script>

<template>
    <section class="panel popular-panel"><div class="panel-heading"><h2>Product Popular</h2><button class="show-all">Show All ↗</button></div><div class="product-table"><div class="table-row table-header"><span>Product</span><span>Price</span><span>Sales</span><span>Status</span></div><div v-for="product in products" :key="product.id" class="table-row"><span class="table-product"><i :class="['shoe-thumb', product.color]"></i><b>{{ product.sku }}</b><small>{{ product.name }}</small></span><span>{{ product.price }}</span><span>{{ product.sales }}</span><span><em class="success-badge">Success</em></span></div></div></section>
</template>
