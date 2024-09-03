<script setup>
import {Head, Link} from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';
import AdminLayout from "@/Layouts/AdminLayout.vue";

defineProps({
    status:{
        type: String
    },
    user:{
        type: Object
    }
});

const page = usePage();
</script>

<template>
    <Head title="Admin Panel"/>

    <AdminLayout>
        <slot/>
    </AdminLayout>
</template>

<style>

</style>
