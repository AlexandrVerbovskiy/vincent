<script setup>
import {Link} from "@inertiajs/vue3";

defineProps({
    title: {
        type: String,
    },
    routeName: {
        type: String,
    },
});
</script>

<template>
    <Link
        :href="route(`${routeName}`)"
        class="text-decoration-none menu-link"
    >{{ title }}
    </Link>
</template>

<style scoped>

</style>
