<script setup>
import TopNavbar from '../Components/TopNavbar.vue';

defineProps({
    message: String,
})
</script>

<template>
    <main class="min-h-screen bg-canvas text-ink">
        <TopNavbar />
    </main>
</template>
