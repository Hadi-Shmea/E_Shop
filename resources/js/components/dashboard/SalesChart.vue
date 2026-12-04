<script setup>
const points = '2,91 28,82 53,88 79,69 105,76 131,62 157,70 183,42 209,68 235,74 261,58 287,62 313,44 339,49 365,27 391,13';
const average = '2,79 28,74 53,80 79,73 105,77 131,69 157,75 183,58 209,72 235,69 261,57 287,62 313,48 339,55 365,35 391,28';
const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Des'];
</script>

<template>
    <section class="panel sales-panel">
        <div class="panel-heading"><div><h2>Your Sales this year</h2><div class="legend"><span class="legend-green"></span>Average Sales value <span class="legend-blue"></span>Average item per sale</div></div><button class="show-all">Show All ↗</button></div>
        <div class="chart-wrap">
            <svg viewBox="0 0 400 112" preserveAspectRatio="none" aria-label="Sales chart">
                <path class="chart-line green-line" :d="`M ${points}`" />
                <path class="chart-line blue-line" :d="`M ${average}`" />
                <line class="chart-marker" x1="183" y1="4" x2="183" y2="108" />
                <circle cx="183" cy="42" r="3" class="chart-dot green-dot" /><circle cx="183" cy="58" r="3" class="chart-dot blue-dot" />
            </svg>
            <div class="chart-tooltip tooltip-one"><small>Average item per sale</small><strong>$21,411,223</strong></div>
            <div class="chart-tooltip tooltip-two"><small>Average sales value</small><strong>$339,091,888</strong></div>
        </div>
        <div class="chart-months"><span v-for="month in months" :key="month">{{ month }}</span></div>
    </section>
</template>
