<script setup>
import AppLayout from "../../Layouts/AppLayout.vue";
</script>

<template>
    <AppLayout>
        <h1 class="text-3xl text-ink">Dashboard</h1>

        <form :action="route('auth.login.logout')" method="post">
            <button type="submit" class="text-danger hover:bg-danger-soft focus-visible:outline-2 focus-visible:outline-danger">Sign out</button>
        </form>
    </AppLayout>
</template>
