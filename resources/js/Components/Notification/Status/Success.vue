<script setup>
import {Link} from "@inertiajs/vue3";

defineProps({
    text:{
        type: String,
    },
})
</script>

<template>
    <div class="alert alert-success" role="alert" style="text-align: center;">
        {{ text }}
        <Link :href="route('home')" class="btn btn-primary success-btn"><span>Ok</span></Link>
    </div>
</template>

<style scoped>

</style>
