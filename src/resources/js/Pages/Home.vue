<script setup>
defineProps({
    message: String,
})
</script>

<template>
    <main class="min-h-screen bg-slate-100 p-8">
        <h1 class="text-3xl font-bold text-indigo-600">{{ message }}</h1>
    </main>
</template>
