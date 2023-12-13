<script setup>
import {Head, Link} from '@inertiajs/vue3';
import MainLayout from "@/Layouts/MainLayout.vue";
import {onMounted, ref} from "vue";
import { usePage } from '@inertiajs/vue3';
import StatusMessage from "@/Components/Notification/StatusMessage.vue";
import AdminLayout from "@/Layouts/AdminLayout.vue";
import UsersTable from "@/Pages/Admin/Tabs/User/UsersTable.vue";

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
