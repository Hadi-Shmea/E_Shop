<script setup>
defineProps({
    userName: { type: String, default: '' },
    userRole: { type: String, default: '' },
});
</script>

<template>
    <header class="dashboard-topbar">
        <label class="global-search"><span>⌕</span><input type="search" placeholder="Search product"></label>
        <div class="topbar-actions">
            <button class="topbar-icon" aria-label="Messages">▱<sup>2</sup></button>
            <button class="topbar-icon" aria-label="Notifications">♧<sup>8</sup></button>
            <div class="topbar-user"><span class="profile-avatar">GH</span><span><strong>{{ userName }}</strong><small>{{ userRole ? userRole.charAt(0).toUpperCase() + userRole.slice(1) : '' }}</small></span><i></i></div>
        </div>
    </header>
</template>
