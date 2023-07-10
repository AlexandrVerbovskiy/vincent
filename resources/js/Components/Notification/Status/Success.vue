<script setup>
import {Link} from "@inertiajs/vue3";

defineProps({
    text:{
        type: String,
    },
})
</script>

<template>
    <div class="alert alert-success" role="alert">
        {{ text }}
        <Link :href="route('home')" class="btn btn-primary success-btn" style="width: 45px">Ok</Link>
    </div>
</template>

<style scoped>

</style>
