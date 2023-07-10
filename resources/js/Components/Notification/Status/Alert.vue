<script setup>
import {Link} from "@inertiajs/vue3";

defineProps({
    text:{
        type: String,
    }
})
</script>

<template>
    <div class="alert alert-danger" role="alert">
        {{ text }}
<!--        <Link :href="route('home')" class="btn btn-primary alert-btn" style="width: 45px;">Ok</Link>-->
    </div>
</template>

<style scoped>

</style>
