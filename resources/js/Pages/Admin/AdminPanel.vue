<script setup>
import {Head, Link} from '@inertiajs/vue3';
import MainLayout from "@/Layouts/MainLayout.vue";
import {onMounted, ref} from "vue";
import { usePage } from '@inertiajs/vue3';
import StatusMessage from "@/Components/Notification/StatusMessage.vue";
import AdminLayout from "@/Layouts/AdminLayout.vue";
import UsersTable from "@/Pages/Admin/Tables/UsersTable.vue";

defineProps({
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
    <Head title="Admin Panel"/>

    <AdminLayout>
        <StatusMessage class="status-msg" :status="status" :user="user" />

        <slot/>
    </AdminLayout>
</template>

<style>

</style>
