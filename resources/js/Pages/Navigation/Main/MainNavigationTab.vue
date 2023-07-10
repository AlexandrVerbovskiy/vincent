<script setup>
import {Link} from '@inertiajs/vue3';

defineProps({
    title: {
        type: String,
    },
    tabs:{
        type: Array
    },
    img:{
        type: String,
    },
    icon:{
        type: String
    }
});
</script>

<template>
    <li class="nav-item has-sub">
        <a href="#" class="mininav-toggle nav-link collapsed">
            <span style="font-size: 25px" :class="img"></span>
            <span style="font-size: 16px" class="nav-label ms-1">{{ title }}</span>
        </a>

        <ul class="mininav-content nav collapse" style="">
            <li v-for="tab in tabs" class="nav-item">
                <Link :href="tab.link" class="nav-link"><span :class="tab.icon" ></span> {{ tab.title }}</Link>
            </li>
        </ul>
    </li>
</template>

<style scoped>

</style>
