<script setup>
defineProps({
    label: { type: String, required: true },
    value: { type: String, required: true },
    change: { type: String, default: '' },
    positive: { type: Boolean, default: true },
    featured: { type: Boolean, default: false },
});
</script>

<template>
    <article :class="['metric-card', { featured }]">
        <div class="metric-heading"><span>{{ label }}</span><b>↗</b></div>
        <strong class="metric-value">{{ value }}</strong>
        <small v-if="change" :class="['metric-change', { negative: !positive }]">↗ {{ change }} <i>From last week</i></small>
    </article>
</template>
