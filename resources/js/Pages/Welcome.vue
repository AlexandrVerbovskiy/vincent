<script setup>
import {Head, Link} from '@inertiajs/vue3';
import MainLayout from "@/Layouts/MainLayout.vue";
import {onMounted, ref} from "vue";
import { usePage } from '@inertiajs/vue3';
import StatusMessage from "@/Components/Notification/StatusMessage.vue";

defineProps({
    laravelVersion: {
        type: String,
    },
    phpVersion: {
        type: String,
    },
    status:{
        type: String
    },
    user:{
        type: Object
    }
});

const page = usePage();

console.log(page.props.auth.user_approved)
</script>

<template>
    <Head title="Welcome"/>

    <MainLayout>
        <StatusMessage class="status-msg" :status="status" :user="user" />

    </MainLayout>
</template>

<style>

</style>
