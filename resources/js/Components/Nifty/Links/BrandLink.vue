<script setup>
import {Link} from "@inertiajs/vue3";

defineProps({
    title: {
        type: String,
    }
});
</script>

<template>
    <Link
        :href="route('home')"
        class="stretched-lin"
        style="text-decoration: none"
    >
        <div class="brand-title">{{ title }}</div>
    </Link>
</template>

<style scoped>

</style>
